<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CashFlowCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Penjualan Produk', 'type' => 'income', 'description' => 'Pendapatan dari penjualan hijab, gamis, dan produk lainnya'],
            ['name' => 'Pendapatan Jasa', 'type' => 'income', 'description' => 'Pendapatan dari jasa tailoring atau styling'],
            ['name' => 'Investasi Modal', 'type' => 'income', 'description' => 'Setoran modal dari pemilik'],
            ['name' => 'Pendapatan Lain', 'type' => 'income', 'description' => 'Pendapatan di luar penjualan utama'],
            ['name' => 'Pembelian Stok', 'type' => 'expense', 'description' => 'Pembelian bahan baku atau produk jadi'],
            ['name' => 'Operasional Toko', 'type' => 'expense', 'description' => 'Sewa, listrik, air, dan biaya operasional'],
            ['name' => 'Gaji Karyawan', 'type' => 'expense', 'description' => 'Gaji dan tunjangan karyawan'],
            ['name' => 'Marketing & Iklan', 'type' => 'expense', 'description' => 'Biaya promosi, iklan, dan pemasaran'],
            ['name' => 'Transportasi & Logistik', 'type' => 'expense', 'description' => 'Biaya pengiriman dan transportasi'],
            ['name' => 'Biaya Lain', 'type' => 'expense', 'description' => 'Pengeluaran di luar kategori utama'],
        ];

        foreach ($categories as $cat) {
            DB::table('cash_flow_categories')->insert($cat + [
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
}
