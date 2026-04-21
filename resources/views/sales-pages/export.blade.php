<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $salesPage->product_name }} — Sales Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">

@php $c = $salesPage->generated_content; @endphp

<div class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-purple-900 text-white py-20 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <div class="inline-block px-3 py-1 bg-indigo-500 bg-opacity-40 rounded-full text-indigo-200 text-sm font-medium mb-6">
            {{ $salesPage->product_name }}
        </div>
        <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">{{ $c['headline'] }}</h1>
        <p class="text-xl text-indigo-200 max-w-2xl mx-auto mb-10">{{ $c['sub_headline'] }}</p>
        <a href="#pricing" class="inline-block px-8 py-4 bg-white text-indigo-900 font-bold rounded-xl hover:bg-indigo-50 transition text-lg">
            {{ $c['cta_primary'] ?? 'Get Started Now' }}
        </a>
        @if(!empty($c['urgency_text']))
            <p class="mt-6 text-indigo-300 text-sm">⚡ {{ $c['urgency_text'] }}</p>
        @endif
    </div>
</div>

@if(!empty($c['benefits']))
<div class="py-16 px-4 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Why Choose Us?</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            @foreach($c['benefits'] as $benefit)
                <div class="flex items-start gap-3 bg-white p-5 rounded-xl border border-gray-100">
                    <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">✓</div>
                    <p class="text-gray-700">{{ $benefit }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if(!empty($c['features']))
<div class="py-16 px-4 bg-white">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Features</h2>
        <div class="grid sm:grid-cols-3 gap-6">
            @foreach($c['features'] as $feature)
                <div class="p-6 rounded-2xl border border-gray-200">
                    <h3 class="font-bold text-gray-800 mb-2">{{ $feature['title'] }}</h3>
                    <p class="text-gray-500 text-sm">{{ $feature['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if(!empty($c['social_proof']))
<div class="py-16 px-4 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">What Our Customers Say</h2>
        <div class="grid sm:grid-cols-3 gap-6">
            @foreach($c['social_proof'] as $t)
                <div class="bg-white p-6 rounded-2xl border border-gray-200">
                    <p class="text-gray-600 text-sm mb-4">"{{ $t['quote'] }}"</p>
                    <p class="font-semibold text-gray-800 text-sm">{{ $t['name'] }}</p>
                    <p class="text-gray-400 text-xs">{{ $t['role'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if(!empty($c['pricing']))
<div id="pricing" class="py-16 px-4 bg-white">
    <div class="max-w-md mx-auto text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-12">Simple Pricing</h2>
        <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-3xl p-8 text-white">
            <p class="text-indigo-200 font-medium mb-2">{{ $c['pricing']['label'] ?? '' }}</p>
            <div class="text-5xl font-bold mb-6">{{ $c['pricing']['price'] }}</div>
            @if(!empty($c['pricing']['includes']))
                <ul class="space-y-3 mb-8 text-left">
                    @foreach($c['pricing']['includes'] as $item)
                        <li class="flex items-center gap-2 text-indigo-100">✓ {{ $item }}</li>
                    @endforeach
                </ul>
            @endif
            <a href="#" class="block w-full py-4 bg-white text-indigo-700 font-bold rounded-xl text-lg text-center">
                {{ $c['cta_primary'] ?? 'Get Started' }}
            </a>
        </div>
    </div>
</div>
@endif

<div class="py-16 px-4 bg-indigo-900 text-white text-center">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-3xl font-bold mb-4">Ready to get started?</h2>
        <p class="text-indigo-300 mb-8">Join thousands of customers who have already transformed their business.</p>
        <a href="#" class="inline-block px-10 py-4 bg-white text-indigo-900 font-bold rounded-xl text-lg">
            {{ $c['cta_primary'] ?? 'Start Now' }}
        </a>
    </div>
</div>

</body>
</html>