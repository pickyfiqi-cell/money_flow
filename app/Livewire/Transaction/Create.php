<?php

namespace App\Livewire\Transaction;

use App\Models\TransactionModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate('required|in:income,expense')]
    public $transactionType = '';

    #[Validate('required|numeric|min:0')]
    public $amount = '';

    #[Validate('required|string|max:255')]
    public $description = '';

    public function save()
    {
        $validated = $this->validate();

        TransactionModel::create([
            'id_user' => Auth::id(),
            'transaction_type' => $validated['transactionType'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
        ]);

        session()->flash('success', 'Transaction added successfully!');

        $this->reset(['transactionType', 'amount', 'description']);
        
        $this->dispatch('transaction-created');
    }

    public function render()
    {
        return view('livewire.transaction.create');
    }
}
