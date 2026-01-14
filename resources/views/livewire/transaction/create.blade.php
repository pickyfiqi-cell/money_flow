<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form wire:submit="save">
        <div class="mb-3">
            <label for="transactionType" class="form-label">Transaction Type</label>
            <select class="form-select @error('transactionType') is-invalid @enderror" 
                    id="transactionType" wire:model="transactionType">
                <option value="">Select Type</option>
                <option value="income">Income</option>
                <option value="expense">Expense</option>
            </select>
            @error('transactionType') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                       id="amount" wire:model="amount" placeholder="0" step="0.01">
            </div>
            @error('amount') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" 
                      id="description" wire:model="description" rows="3" 
                      placeholder="Enter transaction description"></textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled">
            <span wire:loading.remove>
                <i class="bi bi-plus-circle me-2"></i> Add Transaction
            </span>
            <span wire:loading>
                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                Adding...
            </span>
        </button>
    </form>
</div>
