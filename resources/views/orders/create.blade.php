@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Buat Order</h1>
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        @include('orders._form', ['order' => null])
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
