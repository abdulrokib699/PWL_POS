<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    public function run()
    {
        $pembeli = ['Andi', 'Budi', 'Citra', 'Dewi', 'Eka', 'Fani', 'Gilang', 'Hani', 'Iqbal', 'Joko'];
        for ($i = 1; $i <= 10; $i++) {
            DB::table('t_penjualan')->insert([
                'user_id' => rand(1, 3),   // asumsi user_id 1,2,3 dari UserSeeder
                'pembeli' => $pembeli[$i-1],
                'penjualan_kode' => 'TRX' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'penjualan_tanggal' => now()->subDays(rand(0, 30)),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}