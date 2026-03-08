<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Books') }}
            </h2>
            <a href="{{ route('admin.books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                {{ __('+ Add New Book') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                                                @if($book->stock > 0) bg-green-100 text-green-800
                                                @else bg-red-100 text-red-800
                                                @endif
                                            ">{{ $book->stock }}</span>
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
