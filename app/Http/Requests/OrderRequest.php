<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'warehouses_id' => 'required|exists:warehouses,id',
            'jenis_dokumen' => 'required|string|max:15',
            'nomor_bc' => 'required|string|max:10',
            'tanggal_bc' => 'required|date',
            'no_bukti_pemasukan' => 'required|string|max:25',
            'tgl_bukti_pemasukan' => 'required|date',
            'mata_uang' => 'required|string|max:5',
            'nilai_barang' => 'required|numeric|min:0',
            'no_kontrak' => 'nullable|string|max:20',
            'no_faktur' => 'nullable|string|max:20',
            'realisasi' => 'nullable|numeric|min:0',
            'status' => 'required|string|max:25',
        ];
    }
}
