<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('warehouses')->insert([
            ['name' => 'Gudang Pusat', 'code' => 'WH001', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gudang Cabang', 'code' => 'WH002', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
