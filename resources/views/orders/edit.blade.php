@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Order #{{ $order->id }}</h1>
    <form action="{{ route('orders.update', $order) }}" method="POST">
        @csrf
        @method('PUT')
        @include('orders._form', ['order' => $order])
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
