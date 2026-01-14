<div>
    <style>
        .balance-card {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
        }
        
        .balance-card .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .balance-amount {
            font-size: 2.5rem;
            font-weight: 700;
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
    </style>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card balance-card">
                    <div class="card-header">
                        <i class="bi bi-wallet2"></i> Current Balance
                    </div>
                    <div class="card-body text-center">
                        <div class="balance-amount">Rp {{ number_format($balance, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card stat-card income-card">
                    <div class="card-header">
                        <i class="bi bi-arrow-down-circle"></i> Total Income
                    </div>
                    <div class="card-body">
                        <h3 class="text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card stat-card expense-card">
                    <div class="card-header">
                        <i class="bi bi-arrow-up-circle"></i> Total Expense
                    </div>
                    <div class="card-body">
                        <h3 class="text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-plus-circle"></i> Add Transaction
                    </div>
                    <div class="card-body">
                        @livewire('transaction.create')
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-clock-history"></i> Recent Transactions
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        @forelse($transactions->take(5) as $transaction)
                            <div class="transaction-item {{ $transaction->transaction_type == 'income' ? 'income-item' : 'expense-item' }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $transaction->description }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $transaction->created_at->format('d M Y, H:i') }}</small>
                                    </div>
                                    <div class="text-end">
                                        <h5 class="mb-0 {{ $transaction->transaction_type == 'income' ? 'text-success' : 'text-danger' }}">
                                            {{ $transaction->transaction_type == 'income' ? '+' : '-' }} 
                                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-muted">No transactions yet</p>
                        @endforelse
                        
                        @if($transactions->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('transactions') }}" class="btn btn-sm btn-outline-primary">
                                    View All Transactions
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
