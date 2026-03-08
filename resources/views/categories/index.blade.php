@extends('layouts.app')
@section('title', 'Categories - PageTurner')

@section('content')
<!-- Header Section -->
<div class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-primary">Book Categories</h1>
                <p class="text-gray-600 mt-1">Browse our collection by category</p>
            </div>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i> Add Category
                    </a>
                @endif
            @endauth
        </div>
    </div>
</div>

<!-- Categories Grid -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($categories->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category) }}" 
                       class="group bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-lg transition-all duration-300 hover:border-primary">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-gray-800 transition-colors">
                                <i class="fas fa-book text-white text-xl"></i>
                            </div>
                            <h3 class="font-semibold text-lg text-primary mb-2 group-hover:text-gray-800 transition-colors">
                                {{ $category->name }}
                            </h3>
                            <p class="text-sm text-gray-600 mb-3">{{ $category->description }}</p>
                            <div class="flex items-center justify-center text-sm text-gray-500">
                                <i class="fas fa-book-open mr-2"></i>
                                <span>{{ $category->books_count }} book{{ $category->books_count != 1 ? 's' : '' }}</span>
                            </div>
                        </div>
                        
                        @auth
                            @if(auth()->user()->isAdmin())
                                <div class="mt-4 pt-4 border-t border-gray-200 flex justify-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.categories.edit', $category) }}" 
                                       class="text-blue-500 hover:text-blue-700 transition-colors"
                                       onclick="event.stopPropagation()">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" 
                                          method="POST" 
                                          onclick="event.stopPropagation()"
                                          onsubmit="return confirm('Delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 transition-colors">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </a>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                {{ $categories->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <i class="fas fa-folder-open text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Categories Found</h3>
                <p class="text-gray-500 mb-6">Start by creating your first book category.</p>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus mr-2"></i> Create First Category
                        </a>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</section>
@endsection

<style>
.btn {
    @apply px-4 py-2 rounded-md font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2;
}

.btn-primary {
    @apply bg-primary text-white hover:bg-gray-800 focus:ring-primary;
}
</style>
