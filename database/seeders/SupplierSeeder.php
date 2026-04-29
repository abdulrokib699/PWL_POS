<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        DB::table('m_supplier')->insert([
            [
                'supplier_kode' => 'SP001',
                'supplier_nama' => 'PT Sumber Makmur',
                'supplier_alamat' => 'Jl. Raya No. 123, Jakarta'
            ],
            [
                'supplier_kode' => 'SP002',
                'supplier_nama' => 'CV Berkah Jaya',
                'supplier_alamat' => 'Jl. Merdeka No. 45, Bandung'
            ],
            [
                'supplier_kode' => 'SP003',
                'supplier_nama' => 'UD Sejahtera',
                'supplier_alamat' => 'Jl. Kenanga No. 78, Surabaya'
            ]
        ]);
    }
}