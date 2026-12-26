<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function __construct(private ProductImage $images) {}

    public function index()
    {
        return view('admin.products.index', ['categories' => Category::with('products')->orderBy('sort')->orderBy('id')->get()]);
    }

    public function create()
    {
        return $this->form(new Product(['is_active' => true, 'sort' => (Product::max('sort') ?? 0) + 10]));
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $data['image'] = $request->hasFile('photo') ? $this->images->store($request->file('photo'), $data['slug']) : null;
        Product::create($data);

        return redirect()->route('admin.products.index')->with('status', 'Product added.');
    }

    public function edit(Product $product)
    {
        return $this->form($product);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->data($request, $product);
        $old = $product->image;
        if ($request->hasFile('photo')) {
            $data['image'] = $this->images->store($request->file('photo'), $product->slug);
        }
        $product->update($data);
        if ($product->image !== $old) {
            $this->images->delete($old);
        }

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product saved.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        $this->images->delete($product->image);

        return redirect()->route('admin.products.index')->with('status', $product->name.' deleted.');
    }

    private function form(Product $product)
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('sort')->get()]);
    }

    private function data(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:190'],
            // Links, kits and page anchors use the slug, so it is fixed once the product exists.
            'slug' => $product ? ['exclude'] : ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', 'unique:products,slug', 'unique:categories,slug'],
            'code' => ['nullable', 'string', 'max:60'],
            'tag' => ['nullable', 'string', 'max:30'],
            'description' => ['required', 'string', 'max:2000'],
            'features' => ['nullable', 'string', 'max:2000'],
            'specs' => ['nullable', 'string', 'max:4000'],
            'colours' => ['nullable', 'array'],
            'colours.*' => [Rule::in(array_keys(config('supra.colours')))],
            'material' => ['required', 'string', 'max:190'],
            'thickness' => ['nullable', 'string', 'max:190'],
            'packing' => ['nullable', 'string', 'max:190'],
            'catalogue_page' => ['nullable', 'integer', 'min:1', 'max:999'],
            'sort' => ['required', 'integer', 'min:0', 'max:100000'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], ['slug.regex' => 'Use lowercase letters, numbers and hyphens only, for example "face-mask-kids".']);

        return array_merge(Arr::except($data, 'photo'), [
            'features' => $this->lines($data['features'] ?? ''),
            'specs' => array_map(function (string $line) {
                [$label, $value] = array_map('trim', explode(':', $line, 2)) + [1 => ''];
                if ($label === '' || $value === '') {
                    throw ValidationException::withMessages(['specs' => "Write each specification as \"Label: value\". Check this line: $line"]);
                }

                return compact('label', 'value');
            }, $this->lines($data['specs'] ?? '')),
            'colours' => array_values($data['colours'] ?? []),
            'tag_accent' => $request->boolean('tag_accent'),
            'is_active' => $request->boolean('is_active'),
        ]);
    }

    private function lines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $text)), fn ($l) => $l !== ''));
    }
}
