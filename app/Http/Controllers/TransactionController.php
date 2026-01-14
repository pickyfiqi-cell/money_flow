<?php

namespace App\Http\Controllers;

use App\Models\TransactionModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function exportPdf()
    {
        // Hanya data user login yang bisa di-export
        $transactions = TransactionModel::where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $totalIncome = $transactions->where('transaction_type', 'income')->sum('amount');
        $totalExpense = $transactions->where('transaction_type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $pdf = Pdf::loadView('transactionsPdf', compact('transactions', 'totalIncome', 'totalExpense', 'balance'));
        return $pdf->download('transactions-' . date('Y-m-d') . '.pdf');
    }
}
