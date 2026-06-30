<?php

namespace App\Livewire\Cashflow;

use Livewire\Component;
use App\Models\CashFlowTransaction;

class Dashboard extends Component
{
    public $totalIncome = 0;
    public $totalExpense = 0;
    public $balance = 0;
    public $chartLabels = [];
    public $chartIncome = [];
    public $chartExpense = [];
    public $recentTransactions = [];
    public $period = 'month';
    public $periodLabel = '12 Bulan Terakhir';
    public $periodRange = '';

    public $quickAmount = '';
    public $quickDescription = '';
    public $quickType = 'income';

    public function mount()
    {
        $this->loadData();
    }

    public function setPeriod($period)
    {
        $this->period = $period;
        $this->loadData();
    }

    public function loadData()
    {
        $this->loadSummary();
        $this->loadChartData();
        $this->loadRecentTransactions();
    }

    public function quickSave()
    {
        $this->validate([
            'quickAmount' => 'required|numeric|min:0',
            'quickDescription' => 'required|string|max:255',
        ]);

        CashFlowTransaction::create([
            'type' => $this->quickType,
            'amount' => $this->quickAmount,
            'description' => $this->quickDescription,
            'transaction_date' => now(),
        ]);

        $this->reset('quickAmount', 'quickDescription');
        session()->flash('message', 'Transaksi berhasil ditambahkan.');
        $this->dispatch('toast', message: 'Transaksi berhasil ditambahkan.', type: 'success');
        $this->loadData();
    }

    protected function loadSummary()
    {
        $this->totalIncome = CashFlowTransaction::where('type', 'income')->sum('amount');
        $this->totalExpense = CashFlowTransaction::where('type', 'expense')->sum('amount');
        $this->balance = $this->totalIncome - $this->totalExpense;
    }

    protected function loadChartData()
    {
        $this->chartLabels = [];
        $this->chartIncome = [];
        $this->chartExpense = [];

        if ($this->period === 'day') {
            $this->periodLabel = '14 Hari Terakhir';
            $first = now()->subDays(13);
            $last = now();
            $this->periodRange = $first->format('d M Y') . ' - ' . $last->format('d M Y');
            for ($i = 13; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $start = $date->copy()->startOfDay();
                $end = $date->copy()->endOfDay();
                $this->chartLabels[] = $date->format('d M');
                $this->chartIncome[] = CashFlowTransaction::where('type', 'income')
                    ->whereBetween('transaction_date', [$start, $end])->sum('amount');
                $this->chartExpense[] = CashFlowTransaction::where('type', 'expense')
                    ->whereBetween('transaction_date', [$start, $end])->sum('amount');
            }
        } elseif ($this->period === 'year') {
            $this->periodLabel = '6 Tahun Terakhir';
            $first = now()->subYearsNoOverflow(5);
            $last = now();
            $this->periodRange = $first->format('Y') . ' - ' . $last->format('Y');
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subYearsNoOverflow($i);
                $start = $date->copy()->startOfYear();
                $end = $date->copy()->endOfYear();
                $this->chartLabels[] = $date->format('Y');
                $this->chartIncome[] = CashFlowTransaction::where('type', 'income')
                    ->whereBetween('transaction_date', [$start, $end])->sum('amount');
                $this->chartExpense[] = CashFlowTransaction::where('type', 'expense')
                    ->whereBetween('transaction_date', [$start, $end])->sum('amount');
            }
        } else {
            $this->periodLabel = '12 Bulan Terakhir';
            $first = now()->subMonthsNoOverflow(11);
            $last = now();
            $this->periodRange = $first->format('M Y') . ' - ' . $last->format('M Y');
            for ($i = 11; $i >= 0; $i--) {
                $date = now()->subMonthsNoOverflow($i);
                $start = $date->copy()->startOfMonth();
                $end = $date->copy()->endOfMonth();
                $this->chartLabels[] = $date->format('M');
                $this->chartIncome[] = CashFlowTransaction::where('type', 'income')
                    ->whereBetween('transaction_date', [$start, $end])->sum('amount');
                $this->chartExpense[] = CashFlowTransaction::where('type', 'expense')
                    ->whereBetween('transaction_date', [$start, $end])->sum('amount');
            }
        }
    }

    protected function loadRecentTransactions()
    {
        $this->recentTransactions = CashFlowTransaction::orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.cashflow.dashboard')
            ->layout('layouts.cashflow', ['title' => 'Dashboard']);
    }
}
