<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('sales-pages.index') }}" class="text-gray-400 hover:text-gray-600">←</a>
                <h2 class="text-xl font-semibold text-gray-800">{{ $salesPage->product_name }}</h2>
            </div>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('sales-pages.regenerate', $salesPage) }}">
                    @csrf
                    <button class="px-4 py-2 text-sm bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        🔄 Regenerate
                    </button>
                </form>
                <a href="{{ route('sales-pages.export', $salesPage) }}"
                   class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    ⬇ Export HTML
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        @if(session('success'))
            <div class="max-w-4xl mx-auto px-4 mb-6">
                <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @php $c = $salesPage->generated_content; @endphp

        {{-- HERO --}}
        <div class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-purple-900 text-white py-20 px-4">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-block px-3 py-1 bg-indigo-500 bg-opacity-40 rounded-full text-indigo-200 text-sm font-medium mb-6">
                    {{ $salesPage->product_name }}
                </div>
                <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                    {{ $c['headline'] ?? $salesPage->headline }}
                </h1>
                <p class="text-xl text-indigo-200 max-w-2xl mx-auto mb-10">
                    {{ $c['sub_headline'] ?? $salesPage->sub_headline }}
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <button class="px-8 py-4 bg-white text-indigo-900 font-bold rounded-xl hover:bg-indigo-50 transition text-lg">
                        {{ $c['cta_primary'] ?? 'Get Started Now' }}
                    </button>
                    @if(!empty($c['cta_secondary']))
                        <button class="px-8 py-4 bg-indigo-700 text-white font-medium rounded-xl hover:bg-indigo-600 transition text-lg border border-indigo-500">
                            {{ $c['cta_secondary'] }}
                        </button>
                    @endif
                </div>
                @if(!empty($c['urgency_text']))
                    <p class="mt-6 text-indigo-300 text-sm">⚡ {{ $c['urgency_text'] }}</p>
                @endif
            </div>
        </div>

        {{-- PRODUCT DESCRIPTION --}}
        @if(!empty($c['product_description']))
        <div class="py-16 px-4 bg-white">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">About {{ $salesPage->product_name }}</h2>
                <div class="text-gray-600 text-lg leading-relaxed space-y-4">
                    @foreach(explode("\n", $c['product_description']) as $para)
                        @if(trim($para))
                            <p>{{ trim($para) }}</p>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- BENEFITS --}}
        @if(!empty($c['benefits']))
        <div class="py-16 px-4 bg-gray-50">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Why Choose Us?</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach($c['benefits'] as $benefit)
                        <div class="flex items-start gap-3 bg-white p-5 rounded-xl border border-gray-100">
                            <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <p class="text-gray-700">{{ $benefit }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- FEATURES --}}
        @if(!empty($c['features']))
        <div class="py-16 px-4 bg-white">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Features</h2>
                <div class="grid sm:grid-cols-3 gap-6">
                    @foreach($c['features'] as $feature)
                        <div class="p-6 rounded-2xl border border-gray-200 hover:border-indigo-300 hover:shadow-md transition">
                            <div class="w-10 h-10 bg-indigo-600 rounded-xl mb-4"></div>
                            <h3 class="font-bold text-gray-800 mb-2">{{ $feature['title'] }}</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">{{ $feature['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- SOCIAL PROOF --}}
        @if(!empty($c['social_proof']))
        <div class="py-16 px-4 bg-gray-50">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">What Our Customers Say</h2>
                <div class="grid sm:grid-cols-3 gap-6">
                    @foreach($c['social_proof'] as $testimonial)
                        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">"{{ $testimonial['quote'] }}"</p>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $testimonial['name'] }}</p>
                                <p class="text-gray-400 text-xs">{{ $testimonial['role'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- PRICING --}}
        @if(!empty($c['pricing']))
        <div class="py-16 px-4 bg-white">
            <div class="max-w-md mx-auto text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-12">Simple Pricing</h2>
                <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-3xl p-8 text-white shadow-2xl">
                    <p class="text-indigo-200 font-medium mb-2">{{ $c['pricing']['label'] ?? 'Full Access' }}</p>
                    <div class="text-5xl font-bold mb-6">{{ $c['pricing']['price'] }}</div>
                    @if(!empty($c['pricing']['includes']))
                        <ul class="space-y-3 mb-8 text-left">
                            @foreach($c['pricing']['includes'] as $item)
                                <li class="flex items-center gap-2 text-indigo-100">
                                    <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <button class="w-full py-4 bg-white text-indigo-700 font-bold rounded-xl hover:bg-indigo-50 transition text-lg">
                        {{ $c['cta_primary'] ?? 'Get Started' }}
                    </button>
                    @if(!empty($c['urgency_text']))
                        <p class="mt-4 text-indigo-300 text-sm">⚡ {{ $c['urgency_text'] }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- FINAL CTA --}}
        <div class="py-16 px-4 bg-indigo-900 text-white text-center">
            <div class="max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold mb-4">Ready to get started?</h2>
                <p class="text-indigo-300 mb-8">Join thousands of customers who have already transformed their business.</p>
                <button class="px-10 py-4 bg-white text-indigo-900 font-bold rounded-xl hover:bg-indigo-50 transition text-lg">
                    {{ $c['cta_primary'] ?? 'Start Now' }}
                </button>
            </div>
        </div>

        {{-- Footer info --}}
        <div class="py-4 px-4 bg-gray-100 text-center text-xs text-gray-400">
            Generated by AI Sales Page Generator · {{ $salesPage->created_at->format('M d, Y') }}
        </div>
    </div>
</x-app-layout>