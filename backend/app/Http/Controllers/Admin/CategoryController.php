<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('products')->orderBy('sort')->orderBy('id')->get()]);
    }

    public function create()
    {
        $next = (Category::max('sort') ?? 0) + 10;

        return view('admin.categories.form', ['category' => new Category(['sort' => $next, 'home_sort' => $next])]);
    }

    public function store(Request $request)
    {
        Category::create($this->data($request));

        return redirect()->route('admin.categories.index')->with('status', 'Category added. It appears on the site once it has a visible product.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->data($request, $category));

        return redirect()->route('admin.categories.index')->with('status', 'Category saved.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'Move or delete the products in '.$category->name.' first.']);
        }
        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', $category->name.' deleted.');
    }

    private function data(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:190'],
            'slug' => $category ? ['exclude'] : ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', 'unique:categories,slug', 'unique:products,slug'],
            'label' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:500'],
            'summary' => ['nullable', 'string', 'max:190'],
            'sort' => ['required', 'integer', 'min:0', 'max:100000'],
            'home_sort' => ['required', 'integer', 'min:0', 'max:100000'],
        ], ['slug.regex' => 'Use lowercase letters, numbers and hyphens only, for example "arm-sleeves".']);
    }
}
