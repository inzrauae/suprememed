@extends('layouts.admin')
@section('title', 'Products')
@section('actions')<a class="btn" href="{{ route('admin.products.create') }}">Add product</a>@endsection
@section('content')
@foreach ($categories as $category)
<section class="panel">
  <h2>{{ $category->name }}</h2>
  @if ($category->products->isEmpty())<p class="empty">No products here, so the category is hidden on the site.</p>@else
  <div class="scroll"><table><tbody>
    @foreach ($category->products as $product)
    <tr>
      <td style="width:62px"><img class="thumb" src="{{ $product->imageUrl('-xs') }}" alt=""></td>
      <td><a href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a><small>{{ implode(' · ', array_filter([$product->code, $product->material, $product->packing])) }}</small></td>
      <td style="text-align:right"><span @class(['badge', 'badge--won' => $product->is_active])>{{ $product->is_active ? 'Visible' : 'Hidden' }}</span></td>
    </tr>
    @endforeach
  </tbody></table></div>@endif
</section>
@endforeach
@endsection
