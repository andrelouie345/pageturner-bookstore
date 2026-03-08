@extends('layouts.app')
@section('title', 'Add New Book - PageTurner')

@section('content')
<!-- Header Section -->
<div class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-primary">Add New Book</h1>
        <p class="text-gray-600 mt-2">Create a new book entry in the PageTurner catalog</p>
    </div>
</div>

<!-- Form Section -->
<section class="py-12 bg-light">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md border border-gray-200 p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Left Column: Image Upload -->
                <div class="md:col-span-1">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fas fa-image text-primary mr-2"></i> Book Cover
                    </h2>

                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary transition cursor-pointer" id="imageDropZone">
                        <div id="imagePreview" class="hidden">
                            <img id="previewImage" src="" alt="Preview" class="w-full h-auto rounded mb-4">
                            <button type="button" id="clearImage" class="btn btn-outline btn-sm">
                                <i class="fas fa-times mr-2"></i> Change Image
                            </button>
                        </div>

                        <div id="imageUploadPrompt">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4 block"></i>
                            <p class="text-gray-600 font-medium mb-2">Upload Book Cover</p>
                            <p class="text-sm text-gray-500 mb-4">PNG, JPG, GIF up to 2MB</p>
                            <input type="file" name="cover_image" id="cover_image" class="hidden" accept="image/*">
                            <button type="button" id="uploadButton" class="btn btn-primary btn-sm">
                                <i class="fas fa-folder-open mr-2"></i> Choose Image
                            </button>
                        </div>
                    </div>

                    @error('cover_image')
                        <p class="text-red-600 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Right Column: Book Details -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-900 mb-2">Book Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" 
                               placeholder="Enter book title" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('title') border-red-500 @enderror" 
                               required>
                        @error('title')
                            <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Author -->
                    <div>
                        <label for="author" class="block text-sm font-semibold text-gray-900 mb-2">Author <span class="text-red-500">*</span></label>
                        <input type="text" name="author" id="author" value="{{ old('author') }}" 
                               placeholder="Enter author name" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" 
                               required>
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-900 mb-2">Category <span class="text-red-500">*</span></label>
                        <select name="category_id" id="category_id" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" 
                                required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ISBN & Price -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="isbn" class="block text-sm font-semibold text-gray-900 mb-2">ISBN <span class="text-red-500">*</span></label>
                            <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}" 
                                   placeholder="978-3-16-148410" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" 
                                   required>
                            @error('isbn')
                                <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="price" class="block text-sm font-semibold text-gray-900 mb-2">Price <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-600">$</span>
                                <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}" 
                                       placeholder="29.99" 
                                       class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" 
                                       required>
                            </div>
                            @error('price')
                                <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Stock Quantity -->
                    <div>
                        <label for="stock_quantity" class="block text-sm font-semibold text-gray-900 mb-2">Stock Quantity <span class="text-red-500">*</span></label>
                        <input type="number" name="stock_quantity" id="stock_quantity" value="{{ old('stock_quantity', 0) }}" 
                               placeholder="0" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" 
                               required>
                        @error('stock_quantity')
                            <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4" 
                                  placeholder="Enter a detailed description of the book..." 
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent resize-none">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 pt-8 border-t border-gray-200 flex gap-4">
                <a href="{{ route('books.index') }}" class="btn btn-outline flex-1 text-center">
                    <i class="fas fa-arrow-left mr-2"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary flex-1">
                    <i class="fas fa-plus mr-2"></i> Add Book
                </button>
            </div>
        </form>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('cover_image');
    const uploadButton = document.getElementById('uploadButton');
    const clearButton = document.getElementById('clearImage');
    const imageDropZone = document.getElementById('imageDropZone');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const imageUploadPrompt = document.getElementById('imageUploadPrompt');

    uploadButton.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result;
                imagePreview.classList.remove('hidden');
                imageUploadPrompt.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    clearButton.addEventListener('click', function(e) {
        e.preventDefault();
        fileInput.value = '';
        imagePreview.classList.add('hidden');
        imageUploadPrompt.classList.remove('hidden');
    });

    // Drag and drop
    imageDropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        imageDropZone.classList.add('border-primary', 'bg-blue-50');
    });

    imageDropZone.addEventListener('dragleave', () => {
        imageDropZone.classList.remove('border-primary', 'bg-blue-50');
    });

    imageDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        imageDropZone.classList.remove('border-primary', 'bg-blue-50');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            const event = new Event('change', { bubbles: true });
            fileInput.dispatchEvent(event);
        }
    });
});
</script>
@endsection