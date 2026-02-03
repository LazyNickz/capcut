@extends('layouts.app')

@section('title', 'Transfer Account')

@section('content')
    <div class="mb-4">
        <a href="{{ route('accounts.show', $account) }}" class="btn btn-secondary">← Back to Account</a>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
        <!-- Account Summary Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Account to Transfer</h3>
                <span class="status-badge status-{{ str_replace('_', '-', $account->status->value) }}">
                    {{ $account->status->label() }}
                </span>
            </div>
            <div class="card-body">
                <div class="account-info-row mb-3">
                    <span class="account-info-label">Email</span>
                    <span class="account-info-value">{{ $account->email }}</span>
                </div>
                <div class="account-info-row mb-3">
                    <span class="account-info-label">TikTok ID</span>
                    <span class="account-info-value"><code>{{ $account->tiktok_id }}</code></span>
                </div>
                <div class="account-info-row mb-3">
                    <span class="account-info-label">Current Mother</span>
                    <span class="account-info-value">{{ $account->motherAccount?->name ?? 'None' }}</span>
                </div>
                @if($account->countdown)
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Time Remaining</span>
                        <span class="countdown">⏱️ {{ $account->countdown }}</span>
                    </div>
                @endif
                @if($account->currentBuyer)
                    <div class="account-info-row">
                        <span class="account-info-label">Buyer</span>
                        <span class="account-info-value">{{ $account->currentBuyer->name }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Transfer Form -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🔄 Transfer to New Mother</h3>
            </div>
            <div class="card-body">
                @if($availableMothers->isEmpty())
                    <div class="alert alert-warning">
                        ⚠️ No mother accounts available for transfer. All mothers are either full or expired.
                    </div>
                    <a href="{{ route('mothers.create') }}" class="btn btn-primary">Create New Mother Account</a>
                @else
                    <form action="{{ route('accounts.transfer.store', $account) }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="mother_account_id" class="form-label">Select New Mother Account *</label>
                            <select name="mother_account_id" id="mother_account_id" class="form-control" required>
                                <option value="">Choose a mother account...</option>
                                @foreach($availableMothers as $mother)
                                    <option value="{{ $mother['id'] }}" class="{{ $mother['warning'] ? 'text-warning' : '' }}">
                                        {{ $mother['name'] }}
                                        ({{ $mother['available_slots'] }}/30 slots)
                                        - {{ $mother['time_remaining'] }}
                                        @if($mother['warning']) ⚠️ @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="transfer_reason" class="form-label">Reason for Transfer *</label>
                            <select name="transfer_reason" id="transfer_reason" class="form-control" required>
                                <option value="mother_expired">Mother Account Expired</option>
                                <option value="mother_expiring">Mother Account Expiring Soon</option>
                                <option value="mother_banned">Mother Account Banned</option>
                                <option value="optimization">Optimization / Reorganization</option>
                                <option value="manual">Manual Transfer</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea name="notes" id="notes" class="form-control" rows="2"
                                placeholder="Any additional notes..."></textarea>
                        </div>

                        <div class="alert alert-info mb-4">
                            <strong>⚠️ Transfer Confirmation</strong>
                            <br>This will remove the account from its current mother and assign it to the new one.
                            The transfer will be logged and the next transfer due date will be recalculated.
                        </div>

                        <button type="button" class="btn btn-primary btn-lg w-full"
                            data-confirm="Final Check: Are you sure you want to transfer this account to the selected mother?"
                            data-confirm-title="Confirm Transfer" data-confirm-btn="🔄 Transfer Now"
                            data-confirm-type="primary">
                            🔄 Transfer Now
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection