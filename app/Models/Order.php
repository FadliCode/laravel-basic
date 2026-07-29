<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id',
        'warehouses_id',
        'created_by',
        'updated_by',
        'jenis_dokumen',
        'nomor_bc',
        'tanggal_bc',
        'no_bukti_pemasukan',
        'tgl_bukti_pemasukan',
        'mata_uang',
        'nilai_barang',
        'no_kontrak',
        'no_faktur',
        'realisasi',
        'status'
    ];

    protected $casts = [
        'tanggal_bc' => 'date',
        'tgl_bukti_pemasukan' => 'date',
        'nilai_barang' => 'float',
        'realisasi' => 'float',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouses_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
