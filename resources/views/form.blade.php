@extends('layouts.app')

@section('content')

<h2>Contact Form</h2>

<form method="POST" action="/form">
   @csrf
   <input type="text" name="name" placeholder="Enter your name">
   <button type="submit">Send</button>
</form>

@endsection