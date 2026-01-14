<div>
    <style>
        .transaction-item {
            border-left: 4px solid;
            margin-bottom: 0.75rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            padding: 1rem;
            background-color: white;
        }
        
        .transaction-item:hover {
            transform: translateX(5px);
        }
        
        .income-item {
            border-left-color: var(--success);
        }
        
        .expense-item {
            border-left-color: var(--danger);
        }

        .stat-card {
            border-left: 4px solid;
        }
        
        .income-card {
            border-left-color: var(--success);
        }
        
        .expense-card {
            border-left-color: var(--danger);
        }

        .balance-card {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
        }
        
        .balance-card .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
    </style>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card balance-card">
                    <div class="card-header">
                        <i class="bi bi-wallet2"></i> Current Balance
                    </div>
                    <div class="card-body text-center">
                        <h2>Rp {{ number_format($balance, 0, ',', '.') }}</h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card stat-card income-card">
                    <div class="card-header">
                        <i class="bi bi-arrow-down-circle"></i> Total Income
                    </div>
                    <div class="card-body">
                        <h4 class="text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card stat-card expense-card">
                    <div class="card-header">
                        <i class="bi bi-arrow-up-circle"></i> Total Expense
                    </div>
                    <div class="card-body">
                        <h4 class="text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-list-ul"></i> All Transactions</span>
                        <a href="{{ route('transactions.export.pdf') }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download"></i> Export PDF
                        </a>
                    </div>
                    <div class="card-body">
                        @forelse($transactions as $transaction)
                            <div class="transaction-item {{ $transaction->transaction_type == 'income' ? 'income-item' : 'expense-item' }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $transaction->description }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar"></i> {{ $transaction->created_at->format('d M Y, H:i') }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <h5 class="mb-0 {{ $transaction->transaction_type == 'income' ? 'text-success' : 'text-danger' }}">
                                            {{ $transaction->transaction_type == 'income' ? '+' : '-' }} 
                                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                        </h5>
                                        <small class="badge {{ $transaction->transaction_type == 'income' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($transaction->transaction_type) }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: var(--gray);"></i>
                                <p class="text-muted mt-3">No transactions found</p>
                                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Add Your First Transaction
                                </a>
                            </div>
                        @endforelse

                        <div class="mt-4">
                            {{ $transactions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
