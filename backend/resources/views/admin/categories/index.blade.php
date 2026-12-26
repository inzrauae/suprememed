@extends('layouts.admin')
@section('title', 'Categories')
@section('actions')<a class="btn" href="{{ route('admin.categories.create') }}">Add category</a>@endsection
@section('content')
<section class="panel"><div class="scroll"><table>
  <thead><tr><th>Category</th><th>Products</th><th>Position</th><th></th></tr></thead>
  <tbody>@foreach ($categories as $category)
    <tr><td><a href="{{ route('admin.categories.edit', $category) }}">{{ $category->name }}</a><small>{{ $category->summary }}</small></td><td>{{ $category->products_count }}</td><td>{{ $category->sort }}</td>
    <td>@if (! $category->products_count)<x-delete :action="route('admin.categories.destroy', $category)" :confirm="'Delete '.$category->name.'?'" />@endif</td></tr>
  @endforeach</tbody>
</table></div></section>
@endsection
