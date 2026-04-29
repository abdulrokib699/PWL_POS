<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StokSeeder extends Seeder
{
    public function run(): void
    {
        $now_ts = now()->timestamp; // Unix timestamp integer
        $now = now(); // Carbon for timestamps

        DB::table('t_stok')->insert([
            [
                'barang_id'    => 1,
                'user_id'      => 1,
                'supplier_id'  => 1,
                'stok_tanggal' => $now_ts,
                'stok_jumlah'  => 93,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'barang_id'    => 2,
                'user_id'      => 1,
                'supplier_id'  => 2,
                'stok_tanggal' => $now_ts,
                'stok_jumlah'  => 50,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ]);
    }
}