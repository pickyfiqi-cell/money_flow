<?php

namespace App\Livewire\Dashboard;

use App\Models\TransactionModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{
    public $transactions;
    public $balance;
    public $totalIncome;
    public $totalExpense;

    public function mount()
    {
        $this->loadData();
    }

    #[On('transaction-created')]
    public function loadData()
    {
        $this->transactions = TransactionModel::where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $this->totalIncome = $this->transactions
            ->where('transaction_type', 'income')
            ->sum('amount');

        $this->totalExpense = $this->transactions
            ->where('transaction_type', 'expense')
            ->sum('amount');

        $this->balance = $this->totalIncome - $this->totalExpense;
    }

    public function render()
    {
        return view('livewire.dashboard.index')->layout('layouts.app');
    }
}
