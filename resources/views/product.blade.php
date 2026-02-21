@extends('layouts.app')

@section('content')

@if($product)
<h2>{{ $product['name'] }}</h2>
<p>Price: {{ $product['price'] }}$</p>

@if($product['price'] > 1000)
<p>This product is expensive</p>
@else
<p>in stock</p>
@endif

@else
<p>Product not found</p>
@endif

@endsection