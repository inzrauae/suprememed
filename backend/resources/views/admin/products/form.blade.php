@extends('layouts.admin')
@section('title', $product->exists ? $product->name : 'Add product')
@section('actions')
@if ($product->exists)<a class="btn btn--ghost" href="{{ url('products.html') }}#{{ $product->slug }}" target="_blank" rel="noopener">View on site</a>
<x-delete :action="route('admin.products.destroy', $product)" :confirm="'Delete '.$product->name.'? To take it off the site for a while, untick Visible instead.'" />@endif
@endsection
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
@csrf @if ($product->exists) @method('put') @endif
<div class="cols">
  <section class="panel">
    <div class="grid2">
      <x-field name="name" label="Name" :value="$product->name" required />
      <x-field name="category_id" label="Category" :value="$product->category_id" :options="$categories->pluck('name', 'id')->all()" />
      @unless ($product->exists)<x-field name="slug" label="Web address name" hint="Lowercase with hyphens, e.g. arm-sleeve. Cannot be changed later." required />@endunless
      <x-field name="code" label="Product code" :value="$product->code" />
    </div>
    <x-field name="description" label="Description" rows="3" :value="$product->description" required />
    <x-field name="features" label="Key features" rows="4" hint="One per line." :value="implode(PHP_EOL, $product->features)" />
    <x-field name="specs" label="Specifications" rows="5" hint="One per line, as Label: value. Colours are added from the ticks below." :value="collect($product->specs)->map(fn ($s) => $s['label'].': '.$s['value'])->implode(PHP_EOL)" />
    <fieldset><legend>Colours</legend>
      @foreach (config('supra.colours') as $colour => $hex)
        <label class="check"><input type="checkbox" name="colours[]" value="{{ $colour }}" @checked(in_array($colour, $errors->any() ? old('colours', []) : $product->colours))><i style="background:{{ $hex }}"></i>{{ $colour }}</label>
      @endforeach
    </fieldset>
    <h2>Wholesale table</h2>
    <div class="grid2">
      <x-field name="material" label="Material" :value="$product->material" required />
      <x-field name="thickness" label="Thickness" :value="$product->thickness" placeholder="e.g. 15 GSM" />
      <x-field name="packing" label="Packing / size" :value="$product->packing" placeholder="e.g. 100 pcs / pack" />
    </div>
    <button class="btn">Save product</button>
  </section>
  <section class="panel">
    <h2>Photo</h2>
    <p><img src="{{ $product->imageUrl('-sm') }}" alt="" style="max-width:100%;border-radius:10px"></p>
    <x-field name="photo" label="{{ $product->image ? 'Replace photo' : 'Upload photo' }}" type="file" accept="image/jpeg,image/png,image/webp" hint="Square JPG, PNG or WebP, up to 8 MB. 1254 x 1254 or larger looks best." />
    <h2>Display</h2>
    <x-toggle name="is_active" label="Visible on the site" :checked="$product->is_active" />
    <x-field name="sort" label="Position in category" type="number" min="0" :value="$product->sort" hint="Lower numbers come first." required />
    <x-field name="tag" label="Photo label" :value="$product->tag" placeholder="e.g. NEW" />
    <x-toggle name="tag_accent" label="Orange label" :checked="$product->tag_accent" />
    <x-field name="catalogue_page" label="PDF catalogue page" type="number" min="1" :value="$product->catalogue_page" hint="Page number in the PDF file, counting the cover." />
  </section>
</div>
</form>
@endsection
