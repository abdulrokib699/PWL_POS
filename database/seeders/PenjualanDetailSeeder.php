<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanDetailSeeder extends Seeder
{
    public function run()
    {
        for ($penjualan_id = 1; $penjualan_id <= 10; $penjualan_id++) {
            // Ambil 3 barang random berbeda dari ID yang ada (1..15)
            $available_ids = range(1, 15);
            shuffle($available_ids);
            $barang_ids = array_slice($available_ids, 0, 3);
            foreach ($barang_ids as $barang_id) {
                $barang = DB::table('m_barang')->where('barang_id', $barang_id)->first();
                if (!$barang) {
                    continue; // Skip jika barang tidak ada
                }
                $harga = $barang->harga_jual;
                $jumlah = rand(1, 5);
                DB::table('t_penjualan_detail')->insert([
                    'penjualan_id' => $penjualan_id,
                    'barang_id' => $barang_id,
                    'harga' => $harga,
                    'jumlah' => $jumlah,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
    }
}