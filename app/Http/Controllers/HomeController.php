<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionModel;
use Illuminate\Support\Facades\Auth;
 
class HomeController extends Controller
{
    public function dashboard()
    {
        // Ambil transaksi cuma untuk user yang login
        $transactions = TransactionModel::where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Total income
        $totalIncome = $transactions
            ->where('transaction_type', 'income')
            ->sum('amount');

        // Total expense
        $totalExpense = $transactions
            ->where('transaction_type', 'expense')
            ->sum('amount');

        // Saldo akhir
        $balance = $totalIncome - $totalExpense;

        return view('dashboard', [
            'transactions' => $transactions,
            'balance' => $balance,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
        ]);
    }
}
