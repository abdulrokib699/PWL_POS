<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run()
    {
        // Asumsi kategori_id 1..5, supplier_id 1..3
        $barang = [
            // Supplier 1 (PT Sumber Makmur)
            ['kategori_id' => 1, 'supplier_id' => 1, 'barang_kode' => 'BRG001', 'barang_nama' => 'Beras Premium 5kg', 'harga_beli' => 60000, 'harga_jual' => 65000],
            ['kategori_id' => 1, 'supplier_id' => 1, 'barang_kode' => 'BRG002', 'barang_nama' => 'Minyak Goreng 2L', 'harga_beli' => 25000, 'harga_jual' => 28000],
            ['kategori_id' => 2, 'supplier_id' => 1, 'barang_kode' => 'BRG003', 'barang_nama' => 'Air Mineral 600ml', 'harga_beli' => 3000, 'harga_jual' => 4000],
            ['kategori_id' => 2, 'supplier_id' => 1, 'barang_kode' => 'BRG004', 'barang_nama' => 'Jus Buah Kotak', 'harga_beli' => 7000, 'harga_jual' => 10000],
            ['kategori_id' => 3, 'supplier_id' => 1, 'barang_kode' => 'BRG005', 'barang_nama' => 'Mouse Wireless', 'harga_beli' => 80000, 'harga_jual' => 120000],
            // Supplier 2 (CV Berkah Jaya)
            ['kategori_id' => 3, 'supplier_id' => 2, 'barang_kode' => 'BRG006', 'barang_nama' => 'Keyboard USB', 'harga_beli' => 120000, 'harga_jual' => 180000],
            ['kategori_id' => 4, 'supplier_id' => 2, 'barang_kode' => 'BRG007', 'barang_nama' => 'Kaos Polos', 'harga_beli' => 45000, 'harga_jual' => 60000],
            ['kategori_id' => 4, 'supplier_id' => 2, 'barang_kode' => 'BRG008', 'barang_nama' => 'Jaket Hoodie', 'harga_beli' => 120000, 'harga_jual' => 180000],
            ['kategori_id' => 5, 'supplier_id' => 2, 'barang_kode' => 'BRG009', 'barang_nama' => 'Buku Tulis 58 lembar', 'harga_beli' => 4000, 'harga_jual' => 6000],
            ['kategori_id' => 5, 'supplier_id' => 2, 'barang_kode' => 'BRG010', 'barang_nama' => 'Pulpen Hitam', 'harga_beli' => 2000, 'harga_jual' => 3500],
            // Supplier 3 (UD Sejahtera)
            ['kategori_id' => 1, 'supplier_id' => 3, 'barang_kode' => 'BRG011', 'barang_nama' => 'Gula Pasir 1kg', 'harga_beli' => 13000, 'harga_jual' => 15000],
            ['kategori_id' => 1, 'supplier_id' => 3, 'barang_kode' => 'BRG012', 'barang_nama' => 'Tepung Terigu 1kg', 'harga_beli' => 10000, 'harga_jual' => 12500],
            ['kategori_id' => 2, 'supplier_id' => 3, 'barang_kode' => 'BRG013', 'barang_nama' => 'Teh Celup', 'harga_beli' => 8000, 'harga_jual' => 10000],
            ['kategori_id' => 4, 'supplier_id' => 3, 'barang_kode' => 'BRG014', 'barang_nama' => 'Celana Jeans', 'harga_beli' => 150000, 'harga_jual' => 200000],
            ['kategori_id' => 5, 'supplier_id' => 3, 'barang_kode' => 'BRG015', 'barang_nama' => 'Penghapus', 'harga_beli' => 1500, 'harga_jual' => 3000],
        ];
        DB::table('m_barang')->insert($barang);
    }
}