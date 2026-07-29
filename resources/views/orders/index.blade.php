@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Orders</h1>

    <a href="{{ route('orders.create') }}" class="btn btn-primary mb-3">Buat Order</a>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Warehouse</th>
                <th>Nomor BC</th>
                <th>Tanggal BC</th>
                <th>Nilai</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->customer?->name }}</td>
                <td>{{ $order->warehouse?->name }}</td>
                <td>{{ $order->nomor_bc }}</td>
                <td>{{ optional($order->tanggal_bc)->format('Y-m-d') }}</td>
                <td>{{ number_format($order->nilai_barang,2) }}</td>
                <td>{{ $order->status }}</td>
                <td>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus order?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
</div>
@endsection
