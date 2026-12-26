@extends('layouts.admin')
@section('title', $category->exists ? $category->name : 'Add category')
@section('content')
<form class="panel" method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
  @csrf @if ($category->exists) @method('put') @endif
  <div class="grid2">
    <x-field name="name" label="Name" :value="$category->name" required />
    <x-field name="label" label="Short label" :value="$category->label" hint="Shown above the heading, e.g. 01 · Masks" required />
    @unless ($category->exists)<x-field name="slug" label="Web address name" hint="Lowercase with hyphens. Cannot be changed later." required />@endunless
  </div>
  <x-field name="summary" label="Menu summary" :value="$category->summary" hint="Shown in the menu and on the home page, e.g. 3-ply · Non-woven PP · 50 pcs/box" />
  <x-field name="description" label="Description" rows="2" :value="$category->description" />
  <div class="grid2">
    <x-field name="sort" label="Position in menu and products page" type="number" min="0" :value="$category->sort" required />
    <x-field name="home_sort" label="Position on home page" type="number" min="0" :value="$category->home_sort" required />
  </div>
  <button class="btn">Save category</button>
</form>
@endsection
