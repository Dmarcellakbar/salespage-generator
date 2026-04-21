<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('sales-pages.index') }}" class="text-gray-400 hover:text-gray-600">←</a>
            <h2 class="text-xl font-semibold text-gray-800">Create Sales Page</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($errors->has('ai'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                    {{ $errors->first('ai') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-200 p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Product Information</h3>
                    <p class="text-sm text-gray-500 mt-1">Fill in the details and AI will generate a complete sales page</p>
                </div>

                <form method="POST" action="{{ route('sales-pages.store') }}" id="createForm">
                    @csrf

                    {{-- Product Name --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Product / Service Name <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="product_name"
                               value="{{ old('product_name') }}"
                               placeholder="e.g. ProTask — Project Management App"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('product_name') border-red-400 @enderror">
                        @error('product_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Description <span class="text-red-400">*</span>
                        </label>
                        <textarea name="description" rows="3"
                                  placeholder="Briefly describe what your product/service does..."
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Features --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Key Features <span class="text-red-400">*</span>
                        </label>
                        <textarea name="features" rows="3"
                                  placeholder="List key features, separated by commas&#10;e.g. Real-time collaboration, AI-powered analytics, Mobile app, 24/7 support"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('features') border-red-400 @enderror">{{ old('features') }}</textarea>
                        @error('features')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Target Audience --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Target Audience <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="target_audience"
                               value="{{ old('target_audience') }}"
                               placeholder="e.g. Small business owners, freelancers aged 25-45"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('target_audience') border-red-400 @enderror">
                        @error('target_audience')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Price <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="price"
                               value="{{ old('price') }}"
                               placeholder="e.g. $29/month or $299 one-time"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('price') border-red-400 @enderror">
                        @error('price')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- USP --}}
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Unique Selling Points
                            <span class="text-gray-400 font-normal">(optional)</span>
                        </label>
                        <textarea name="unique_selling_points" rows="2"
                                  placeholder="What makes you different from competitors?"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('unique_selling_points') }}</textarea>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" id="submitBtn"
                            class="w-full py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition flex items-center justify-center gap-2">
                        <span id="btnText">✨ Generate Sales Page</span>
                        <span id="btnLoading" class="hidden">
                            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            Generating... please wait
                        </span>
                    </button>
                </form>
            </div>

            {{-- Templates --}}
            <div class="mt-6">
                <p class="text-sm font-medium text-gray-600 mb-3">Quick templates:</p>
                <div class="flex flex-wrap gap-2">
                    <button onclick="fillTemplate('saas')"
                            class="px-3 py-1.5 text-xs bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600">
                        🚀 SaaS App
                    </button>
                    <button onclick="fillTemplate('course')"
                            class="px-3 py-1.5 text-xs bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600">
                        📚 Online Course
                    </button>
                    <button onclick="fillTemplate('agency')"
                            class="px-3 py-1.5 text-xs bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600">
                        🏢 Agency Service
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('createForm').addEventListener('submit', function() {
        document.getElementById('btnText').classList.add('hidden');
        document.getElementById('btnLoading').classList.remove('hidden');
        document.getElementById('submitBtn').disabled = true;
    });

    const templates = {
        saas: {
            product_name: 'ProTask — Project Management App',
            description: 'A powerful project management tool that helps teams collaborate in real-time, track progress, and deliver projects on time.',
            features: 'Real-time collaboration, AI-powered task prioritization, Gantt charts, Time tracking, Mobile app, 100+ integrations',
            target_audience: 'Small to medium business owners and team leads aged 25-45',
            price: '$29/month per team',
            unique_selling_points: 'The only PM tool with built-in AI that automatically reassigns tasks when deadlines are at risk'
        },
        course: {
            product_name: 'Zero to Full-Stack Developer Bootcamp',
            description: 'A comprehensive 12-week online bootcamp that takes complete beginners to job-ready full-stack developers.',
            features: 'Live weekly sessions, 1-on-1 mentoring, Real project portfolio, Job placement support, Lifetime access, Community forum',
            target_audience: 'Career changers and beginners aged 20-35 who want to break into tech',
            price: '$997 one-time or $97/month',
            unique_selling_points: 'Pay nothing until you land a job — our income share option means we only succeed when you do'
        },
        agency: {
            product_name: 'GrowthLab Digital Marketing Agency',
            description: 'Full-service digital marketing agency specializing in helping e-commerce brands scale from $10k to $100k/month.',
            features: 'Facebook & Google Ads management, SEO optimization, Email marketing, Conversion rate optimization, Monthly reporting, Dedicated account manager',
            target_audience: 'E-commerce store owners doing $10k-$50k/month who want to scale',
            price: 'Starting at $2,500/month',
            unique_selling_points: 'Guaranteed 3x ROAS in 90 days or we work for free'
        }
    };

    function fillTemplate(type) {
        const t = templates[type];
        document.querySelector('[name=product_name]').value = t.product_name;
        document.querySelector('[name=description]').value = t.description;
        document.querySelector('[name=features]').value = t.features;
        document.querySelector('[name=target_audience]').value = t.target_audience;
        document.querySelector('[name=price]').value = t.price;
        document.querySelector('[name=unique_selling_points]').value = t.unique_selling_points;
    }
    </script>
</x-app-layout>