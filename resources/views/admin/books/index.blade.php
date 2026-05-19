<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Manage Books') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Import, export and manage your book catalog from one place.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.books.import.template') }}" class="inline-flex items-center gap-2 bg-gray-100 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-200">
                    {{ __('Download Template') }}
                </a>
                <button type="button" onclick="document.getElementById('import-section').classList.toggle('hidden')" class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                    {{ __('Import Books') }}
                </button>
                <button type="button" onclick="document.getElementById('export-section').classList.toggle('hidden')" class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    {{ __('Export Books') }}
                </button>
                <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                    {{ __('+ Add New Book') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6 mb-6">
                @if(session('success'))
                    <div class="rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="import-section" class="hidden bg-white shadow-sm sm:rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">{{ __('Import Books') }}</h3>
                    <form action="{{ route('admin.books.import') }}" method="POST" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2 items-end">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Excel/CSV File') }}</label>
                            <input type="file" name="file" accept=".xlsx,.csv" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Duplicate handling') }}</label>
                            <select name="duplicates_action" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="skip">{{ __('Skip duplicates') }}</option>
                                <option value="update">{{ __('Update duplicates') }}</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                                {{ __('Upload and Queue Import') }}
                            </button>
                        </div>
                    </form>
                </div>

                <div id="export-section" class="hidden bg-white shadow-sm sm:rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">{{ __('Export Books') }}</h3>
                    <form action="{{ route('admin.books.export') }}" method="GET" class="grid gap-4 sm:grid-cols-2 items-end">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Export format') }}</label>
                            <select name="format" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="xlsx">XLSX</option>
                                <option value="csv">CSV</option>
                                <option value="pdf">PDF</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Category filter') }}</label>
                            <input type="text" name="category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="{{ __('e.g. Fiction') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Minimum price') }}</label>
                            <input type="number" name="min_price" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Maximum price') }}</label>
                            <input type="number" name="max_price" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                                {{ __('Download Export') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="border-b bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Title</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Author</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Category</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Price</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Stock</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Rating</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($books as $book)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-2 text-sm font-medium">{{ $book->title }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $book->author }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $book->category->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-2 text-sm">${{ number_format($book->price, 2) }}</td>
                                        <td class="px-4 py-2 text-sm">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                @if($book->stock_quantity > 0) bg-green-100 text-green-800
                                                @else bg-red-100 text-red-800
                                                @endif
                                            ">{{ $book->stock_quantity }}</span>
                                        </td>
                                        <td class="px-4 py-2 text-sm">{{ number_format($book->average_rating, 1) }}/5.0</td>
                                        <td class="px-4 py-2 text-sm">
                                            <a href="{{ route('admin.books.edit', $book) }}" class="text-blue-600 hover:text-blue-900 mr-2">Edit</a>
                                            <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-2 text-center text-gray-500">{{ __('No books found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $books->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
