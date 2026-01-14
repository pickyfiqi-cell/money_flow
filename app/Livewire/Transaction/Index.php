<?php

namespace App\Livewire\Transaction;

use App\Models\TransactionModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[On('transaction-created')]
    public function refreshTransactions()
    {
        $this->resetPage();
    }

    public function render()
    {
        $transactions = TransactionModel::where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $allTransactions = TransactionModel::where('id_user', Auth::id())->get();
        $totalIncome = $allTransactions->where('transaction_type', 'income')->sum('amount');
        $totalExpense = $allTransactions->where('transaction_type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        return view('livewire.transaction.index', [
            'transactions' => $transactions,
            'balance' => $balance,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
        ])->layout('layouts.app');
    }
}
