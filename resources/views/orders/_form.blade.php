@php
    $o = old() ? (object)old() : ($order ?? null);
@endphp

<div class="mb-3">
    <label class="form-label">Customer</label>
    <select name="customer_id" class="form-control">
        <option value="">-- Pilih customer --</option>
        @foreach($customers as $id => $name)
            <option value="{{ $id }}" {{ (($o && isset($o->customer_id) && $o->customer_id == $id) || ($order && $order->customer_id == $id)) ? 'selected' : '' }}>{{ $name }}</option>
        @endforeach
    </select>
    @error('customer_id')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Warehouse</label>
    <select name="warehouses_id" class="form-control">
        <option value="">-- Pilih warehouse --</option>
        @foreach($warehouses as $id => $name)
            <option value="{{ $id }}" {{ (($o && isset($o->warehouses_id) && $o->warehouses_id == $id) || ($order && $order->warehouses_id == $id)) ? 'selected' : '' }}>{{ $name }}</option>
        @endforeach
    </select>
    @error('warehouses_id')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Jenis Dokumen</label>
    <input type="text" name="jenis_dokumen" class="form-control" value="{{ $o->jenis_dokumen ?? $order->jenis_dokumen ?? '' }}">
    @error('jenis_dokumen')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Nomor BC</label>
        <input type="text" name="nomor_bc" class="form-control" value="{{ $o->nomor_bc ?? $order->nomor_bc ?? '' }}">
        @error('nomor_bc')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Tanggal BC</label>
        <input type="date" name="tanggal_bc" class="form-control" value="{{ $o->tanggal_bc ?? (isset($order->tanggal_bc) ? $order->tanggal_bc->format('Y-m-d') : '') }}">
        @error('tanggal_bc')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">No Bukti Pemasukan</label>
        <input type="text" name="no_bukti_pemasukan" class="form-control" value="{{ $o->no_bukti_pemasukan ?? $order->no_bukti_pemasukan ?? '' }}">
        @error('no_bukti_pemasukan')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Tgl Bukti Pemasukan</label>
        <input type="date" name="tgl_bukti_pemasukan" class="form-control" value="{{ $o->tgl_bukti_pemasukan ?? (isset($order->tgl_bukti_pemasukan) ? $order->tgl_bukti_pemasukan->format('Y-m-d') : '') }}">
        @error('tgl_bukti_pemasukan')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label">Mata Uang</label>
        <input type="text" name="mata_uang" class="form-control" value="{{ $o->mata_uang ?? $order->mata_uang ?? '' }}">
        @error('mata_uang')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Nilai Barang</label>
        <input type="number" step="0.01" name="nilai_barang" class="form-control" value="{{ $o->nilai_barang ?? $order->nilai_barang ?? '' }}">
        @error('nilai_barang')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">No Kontrak</label>
        <input type="text" name="no_kontrak" class="form-control" value="{{ $o->no_kontrak ?? $order->no_kontrak ?? '' }}">
        @error('no_kontrak')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">No Faktur</label>
        <input type="text" name="no_faktur" class="form-control" value="{{ $o->no_faktur ?? $order->no_faktur ?? '' }}">
        @error('no_faktur')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Realisasi</label>
        <input type="number" step="0.01" name="realisasi" class="form-control" value="{{ $o->realisasi ?? $order->realisasi ?? '' }}">
        @error('realisasi')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <input type="text" name="status" class="form-control" value="{{ $o->status ?? $order->status ?? '' }}">
    @error('status')<div class="text-danger">{{ $message }}</div>@enderror
</div>
