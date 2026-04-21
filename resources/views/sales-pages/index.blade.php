<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">My Sales Pages</h2>
            <a href="{{ route('sales-pages.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                + Create New
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if($salesPages->isEmpty())
                <div class="text-center py-20">
                    <div class="text-6xl mb-4">📄</div>
                    <h3 class="text-lg font-medium text-gray-700 mb-2">No sales pages yet</h3>
                    <p class="text-gray-400 mb-6">Create your first AI-powered sales page</p>
                    <a href="{{ route('sales-pages.create') }}"
                       class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        Create Sales Page
                    </a>
                </div>
            @else
                <div class="grid gap-4">
                    @foreach($salesPages as $page)
                        <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-3 mb-1">
                                    <h3 class="font-semibold text-gray-800 truncate">{{ $page->product_name }}</h3>
                                    <span class="px-2 py-0.5 text-xs rounded-full
                                        {{ $page->status === 'generated' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $page->status }}
                                    </span>
                                </div>
                                @if($page->headline)
                                    <p class="text-sm text-gray-500 truncate">{{ $page->headline }}</p>
                                @endif
                                <p class="text-xs text-gray-400 mt-1">{{ $page->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex items-center gap-2 ml-4">
                                <a href="{{ route('sales-pages.show', $page) }}"
                                   class="px-3 py-1.5 text-sm bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition">
                                    Preview
                                </a>
                                <a href="{{ route('sales-pages.export', $page) }}"
                                   class="px-3 py-1.5 text-sm bg-gray-50 text-gray-600 rounded-lg hover:bg-gray-100 transition">
                                    Export
                                </a>
                                <form method="POST" action="{{ route('sales-pages.destroy', $page) }}"
                                      onsubmit="return confirm('Delete this sales page?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 text-sm bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $salesPages->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>