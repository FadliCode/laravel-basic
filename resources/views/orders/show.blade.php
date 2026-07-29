@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Order #{{ $order->id }}</h1>

    <table class="table">
        <tr><th>Customer</th><td>{{ $order->customer?->name }}</td></tr>
        <tr><th>Warehouse</th><td>{{ $order->warehouse?->name }}</td></tr>
        <tr><th>Jenis Dokumen</th><td>{{ $order->jenis_dokumen }}</td></tr>
        <tr><th>Nomor BC</th><td>{{ $order->nomor_bc }}</td></tr>
        <tr><th>Tanggal BC</th><td>{{ optional($order->tanggal_bc)->format('Y-m-d') }}</td></tr>
        <tr><th>No Bukti Pemasukan</th><td>{{ $order->no_bukti_pemasukan }}</td></tr>
        <tr><th>Tgl Bukti Pemasukan</th><td>{{ optional($order->tgl_bukti_pemasukan)->format('Y-m-d') }}</td></tr>
        <tr><th>Mata Uang</th><td>{{ $order->mata_uang }}</td></tr>
        <tr><th>Nilai Barang</th><td>{{ number_format($order->nilai_barang,2) }}</td></tr>
        <tr><th>No Kontrak</th><td>{{ $order->no_kontrak }}</td></tr>
        <tr><th>No Faktur</th><td>{{ $order->no_faktur }}</td></tr>
        <tr><th>Realisasi</th><td>{{ number_format($order->realisasi ?? 0,2) }}</td></tr>
        <tr><th>Status</th><td>{{ $order->status }}</td></tr>
    </table>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
