<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CashFlowTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $transactions = [];
        $startDate = now()->subMonths(6)->startOfMonth();

        for ($i = 0; $i < 150; $i++) {
            $date = $startDate->copy()->addDays(rand(0, 180));
            $isIncome = rand(0, 1);
            $amount = $isIncome
                ? rand(500000, 25000000)
                : rand(100000, 15000000);

            $transactions[] = [
                'type' => $isIncome ? 'income' : 'expense',
                'amount' => $amount,
                'description' => $isIncome
                    ? 'Transaksi penjualan #INV-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT)
                    : 'Pembayaran ' . ['Stok barang', 'Listrik', 'Gaji', 'Sewa', 'Iklan', 'Pengiriman', 'ATK'][rand(0, 6)],
                'category_id' => $isIncome ? rand(1, 4) : rand(5, 10),
                'transaction_date' => $date->format('Y-m-d'),
                'payment_method' => ['Tunai', 'Transfer Bank', 'QRIS', 'Kartu Kredit'][rand(0, 3)],
                'reference_number' => 'REF-' . strtoupper(substr(md5(rand()), 0, 8)),
                'notes' => rand(0, 1) ? 'Transaksi otomatis' : null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('cash_flow_transactions')->insert($transactions);
    }
}
