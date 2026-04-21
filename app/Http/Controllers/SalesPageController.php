<?php

namespace App\Http\Controllers;

use App\Models\SalesPage;
use App\Services\GroqService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SalesPageController extends Controller
{
    // Halaman history semua sales page user
    public function index()
    {
        $salesPages = SalesPage::where('user_id', Auth::id())
                               ->latest()
                               ->paginate(10);
        return view('sales-pages.index', compact('salesPages'));
    }

    // Halaman form input
    public function create()
    {
        return view('sales-pages.create');
    }

    // Proses generate via AI
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name'          => 'required|string|max:255',
            'description'           => 'required|string',
            'features'              => 'required|string',
            'target_audience'       => 'required|string|max:255',
            'price'                 => 'required|string|max:100',
            'unique_selling_points' => 'nullable|string',
        ]);

        // Simpan dulu ke DB dengan status draft
        $salesPage = SalesPage::create([
            ...$validated,
            'user_id' => Auth::id(),
            'status'  => 'draft',
        ]);

        try {
            $prompt  = $this->buildPrompt($validated);
            $groq    = new GroqService();
            $content = $groq->generate($prompt);

            $salesPage->update([
                'headline'          => $content['headline'] ?? '',
                'sub_headline'      => $content['sub_headline'] ?? '',
                'generated_content' => $content,
                'status'            => 'generated',
            ]);

        } catch (\Exception $e) {
            $salesPage->delete();
            return back()
                ->withErrors(['ai' => 'Gagal generate konten: ' . $e->getMessage()])
                ->withInput();
        }

        return redirect()->route('sales-pages.show', $salesPage->id)
                         ->with('success', 'Sales page berhasil dibuat!');
    }

    // Preview satu sales page
    public function show(SalesPage $salesPage)
    {
        abort_if($salesPage->user_id !== Auth::id(), 403);
        return view('sales-pages.show', compact('salesPage'));
    }

    // Hapus sales page
    public function destroy(SalesPage $salesPage)
    {
        abort_if($salesPage->user_id !== Auth::id(), 403);
        $salesPage->delete();
        return redirect()->route('sales-pages.index')
                         ->with('success', 'Sales page berhasil dihapus.');
    }

    // Export sebagai file HTML
    public function export(SalesPage $salesPage)
    {
        abort_if($salesPage->user_id !== Auth::id(), 403);

        $html     = view('sales-pages.export', compact('salesPage'))->render();
        $filename = Str::slug($salesPage->product_name) . '-sales-page.html';

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    // Re-generate ulang konten yang sama
    public function regenerate(SalesPage $salesPage)
    {
        abort_if($salesPage->user_id !== Auth::id(), 403);

        try {
            $prompt  = $this->buildPrompt([
                'product_name'          => $salesPage->product_name,
                'description'           => $salesPage->description,
                'features'              => $salesPage->features,
                'target_audience'       => $salesPage->target_audience,
                'price'                 => $salesPage->price,
                'unique_selling_points' => $salesPage->unique_selling_points,
            ]);

            $grok    = new GrokService();
            $content = $grok->generate($prompt);

            $salesPage->update([
                'headline'          => $content['headline'] ?? '',
                'sub_headline'      => $content['sub_headline'] ?? '',
                'generated_content' => $content,
                'status'            => 'generated',
            ]);

        } catch (\Exception $e) {
            return back()->withErrors(['ai' => 'Gagal re-generate: ' . $e->getMessage()]);
        }

        return redirect()->route('sales-pages.show', $salesPage->id)
                         ->with('success', 'Sales page berhasil di-regenerate!');
    }

    // Helper: bangun prompt untuk AI
    private function buildPrompt(array $data): string
    {
        $usp = $data['unique_selling_points'] ?? 'Not specified';

        return <<<PROMPT
        Create a complete sales page for the following product. Return ONLY a JSON object with this exact structure:

        {
          "headline": "compelling main headline",
          "sub_headline": "supporting sub-headline",
          "product_description": "engaging 2-3 paragraph product description",
          "benefits": ["benefit 1", "benefit 2", "benefit 3", "benefit 4", "benefit 5"],
          "features": [
            {"title": "Feature Name", "description": "Feature explanation"},
            {"title": "Feature Name", "description": "Feature explanation"},
            {"title": "Feature Name", "description": "Feature explanation"}
          ],
          "social_proof": [
            {"name": "Customer Name", "role": "Job Title", "quote": "Testimonial text"},
            {"name": "Customer Name", "role": "Job Title", "quote": "Testimonial text"},
            {"name": "Customer Name", "role": "Job Title", "quote": "Testimonial text"}
          ],
          "pricing": {
            "price": "{$data['price']}",
            "label": "pricing label or plan name",
            "includes": ["item 1", "item 2", "item 3"]
          },
          "cta_primary": "Primary call to action text",
          "cta_secondary": "Secondary call to action text",
          "urgency_text": "Urgency or scarcity text"
        }

        Product Details:
        - Product Name: {$data['product_name']}
        - Description: {$data['description']}
        - Features: {$data['features']}
        - Target Audience: {$data['target_audience']}
        - Price: {$data['price']}
        - Unique Selling Points: {$usp}

        Write compelling, persuasive copy targeted at: {$data['target_audience']}.
        PROMPT;
    }
}