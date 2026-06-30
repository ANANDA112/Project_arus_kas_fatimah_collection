<?php

namespace App\Livewire\Cashflow;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CashFlowTransaction;

class Expense extends Component
{
    use WithPagination;

    public $search = '';
    public $isEditing = false;
    public $editId = null;
    public $amount = '';
    public $description = '';
    public $transaction_date = '';
    public $payment_method = '';
    public $reference_number = '';
    public $notes = '';

    protected $rules = [
        'amount' => 'required|numeric|min:0',
        'description' => 'required|string|max:255',
        'transaction_date' => 'required|date',
        'payment_method' => 'nullable|string|max:50',
        'reference_number' => 'nullable|string|max:100',
        'notes' => 'nullable|string',
    ];

    public function mount()
    {
        $this->transaction_date = now()->format('Y-m-d');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->isEditing = true;
        $this->editId = null;
        $this->transaction_date = now()->format('Y-m-d');
    }

    public function edit($id)
    {
        $t = CashFlowTransaction::findOrFail($id);
        $this->isEditing = true;
        $this->editId = $id;
        $this->amount = $t->amount;
        $this->description = $t->description;
        $this->transaction_date = $t->transaction_date->format('Y-m-d');
        $this->payment_method = $t->payment_method;
        $this->reference_number = $t->reference_number;
        $this->notes = $t->notes;
    }

    public function save()
    {
        $this->validate();
        $data = [
            'type' => 'expense',
            'amount' => $this->amount,
            'description' => $this->description,
            'transaction_date' => $this->transaction_date,
            'payment_method' => $this->payment_method ?: null,
            'reference_number' => $this->reference_number ?: null,
            'notes' => $this->notes ?: null,
        ];

        if ($this->editId) {
            CashFlowTransaction::findOrFail($this->editId)->update($data);
            session()->flash('message', 'Pengeluaran berhasil diperbarui.');
            $this->dispatch('toast', message: 'Pengeluaran berhasil diperbarui.', type: 'success');
        } else {
            CashFlowTransaction::create($data);
            session()->flash('message', 'Pengeluaran berhasil ditambahkan.');
            $this->dispatch('toast', message: 'Pengeluaran berhasil ditambahkan.', type: 'success');
        }
        $this->resetForm();
    }

    public function delete($id)
    {
        CashFlowTransaction::findOrFail($id)->delete();
        session()->flash('message', 'Pengeluaran berhasil dihapus.');
        $this->dispatch('toast', message: 'Pengeluaran berhasil dihapus.', type: 'success');
    }

    public function resetForm()
    {
        $this->isEditing = false;
        $this->editId = null;
        $this->amount = '';
        $this->description = '';
        $this->transaction_date = now()->format('Y-m-d');
        $this->payment_method = '';
        $this->reference_number = '';
        $this->notes = '';
    }

    public function cancel()
    {
        $this->resetForm();
    }

    public function render()
    {
        $query = CashFlowTransaction::where('type', 'expense');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                  ->orWhere('reference_number', 'like', '%' . $this->search . '%');
            });
        }

        return view('livewire.cashflow.expense', [
            'transactions' => $query->orderBy('transaction_date', 'desc')->paginate(15),
        ])->layout('layouts.cashflow', ['title' => 'Pengeluaran']);
    }
}
