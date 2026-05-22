<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        DB::table('suppliers')->insert([
            'SupplierName' => 'Test Supplier',
            'ContactInfo' => '123456789',
        ]);
    }
}
