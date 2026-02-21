@extends('layouts.app')

@section('content')

<h2>Products</h2>

@foreach($products as $product)
<p>
   {{ $product['name'] }} - {{ $product['price'] }}$
   <a href="/product?id={{ $product['id'] }}">View</a>
</p>
@endforeach

@endsection