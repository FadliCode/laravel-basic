<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('warehouses_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->string('jenis_dokumen', 15);
            $table->string('nomor_bc', 50)->nullable();
            $table->date('tanggal_bc')->nullable();

            $table->string('no_bukti_pemasukan', 25)->nullable();
            $table->date('tgl_bukti_pemasukan')->nullable();

            $table->string('mata_uang', 5)->default('USD');
            $table->decimal('nilai_barang', 15, 2)->default(0);

            $table->string('no_kontrak', 50)->nullable();
            $table->string('no_faktur', 50)->nullable();

            $table->decimal('realisasi', 15, 2)->default(0);

            $table->string('status', 25)->default('draft');

            $table->softDeletes();
            $table->timestamps();

            $table->index('customer_id');
            $table->index('warehouses_id');

            // foreign keys commented to avoid migration failures if tables don't exist yet in other branches
            // $table->foreign('customer_id')->references('id')->on('customers')->onDelete('restrict');
            // $table->foreign('warehouses_id')->references('id')->on('warehouses')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('customers');
    }
};
