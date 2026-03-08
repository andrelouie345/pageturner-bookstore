<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('books')->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        if (request()->routeIs('admin.categories.*')) {
            return view('admin.categories.create');
        }

        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        if ($request->routeIs('admin.categories.*')) {
            return redirect()->route('admin.categories.index')
                ->with('success', 'Category created successfully!');
        }

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully!');
    }

    public function show(Category $category)
    {
        $books = $category->books()->withCount('reviews');
        
        if (request()->has('search')) {
            $search = request('search');
            $books->where(function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%");
            });
        }
        
        $books = $books->paginate(12);
        return view('categories.show', compact('category', 'books'));
    }

    public function edit(Category $category)
    {
        if (request()->routeIs('admin.categories.*')) {
            return view('admin.categories.edit', compact('category'));
        }

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        if ($request->routeIs('admin.categories.*')) {
            return redirect()->route('admin.categories.index')
                ->with('success', 'Category updated successfully!');
        }

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        if (request()->routeIs('admin.categories.*')) {
            return redirect()->route('admin.categories.index')
                ->with('success', 'Category deleted successfully!');
        }

        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully!');
    }
}
