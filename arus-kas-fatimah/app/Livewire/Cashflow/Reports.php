<?php

namespace App\Livewire\Cashflow;

use Livewire\Component;
use App\Models\CashFlowTransaction;

class Reports extends Component
{
    public $dateFrom = '';
    public $dateTo = '';
    public $typeFilter = '';

    public $totalIncome = 0;
    public $totalExpense = 0;
    public $balance = 0;
    public $transactions = [];

    public function mount()
    {
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
        $this->filter();
    }

    public function filter()
    {
        $query = CashFlowTransaction::whereBetween('transaction_date', [$this->dateFrom, $this->dateTo]);

        if ($this->typeFilter) {
            $query->where('type', $this->typeFilter);
        }

        $this->transactions = $query->orderBy('transaction_date', 'desc')->get();
        $this->totalIncome = $this->transactions->where('type', 'income')->sum('amount');
        $this->totalExpense = $this->transactions->where('type', 'expense')->sum('amount');
        $this->balance = $this->totalIncome - $this->totalExpense;
    }

    public function export()
    {
        $this->filter();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="laporan-arus-kas-'.now()->format('Y-m-d').'.csv"',
        ];

        $callback = function () {
            $output = fopen('php://output', 'w');
            fwrite($output, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($output, ['Tanggal', 'Deskripsi', 'Tipe', 'Pemasukan', 'Pengeluaran', 'Metode', 'Referensi']);
            foreach ($this->transactions as $t) {
                fputcsv($output, [
                    $t->transaction_date->format('d/m/Y'),
                    $t->description,
                    $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                    $t->type === 'income' ? number_format($t->amount, 0, ',', '.') : '0',
                    $t->type === 'expense' ? number_format($t->amount, 0, ',', '.') : '0',
                    $t->payment_method ?? '-',
                    $t->reference_number ?? '-',
                ]);
            }
            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        return view('livewire.cashflow.reports')
            ->layout('layouts.cashflow', ['title' => 'Laporan']);
    }
}
