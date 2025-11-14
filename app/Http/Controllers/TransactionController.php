<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        // Ambil transaksi user login doang
        $transactions = TransactionModel::where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung saldo user
        $balance = $transactions->where('transaction_type', 'income')->sum('amount')
                 - $transactions->where('transaction_type', 'expense')->sum('amount');

        return view('transactions.index', [
            'transactions' => $transactions,
            'balance' => $balance,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'transactionType' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
        ]);

        // Simpan transaksi dan tempelin ID user login
        TransactionModel::create([
            'id_user' => Auth::id(),
            'transaction_type' => $request->transactionType,
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Transaction added successfully!');
    }

    public function showTransaction()
    {
        $transactions = TransactionModel::where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalIncome = $transactions->where('transaction_type', 'income')->sum('amount');
        $totalExpense = $transactions->where('transaction_type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        return view('transactions', [
            'transactions' => $transactions,
            'balance' => $balance,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
        ]);
    }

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
        return $pdf->download('transactions.pdf');
    }
}
