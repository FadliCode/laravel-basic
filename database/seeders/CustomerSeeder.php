<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('customers')->insert([
            ['name' => 'PT. Satu', 'code' => 'CUST001', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'PT. Dua', 'code' => 'CUST002', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
