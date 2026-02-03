@extends('layouts.app')

@section('title', $buyer->name)

@section('content')
    <div class="mb-4">
        <a href="{{ route('buyers.index') }}" class="btn btn-secondary">← Back to Buyers</a>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
        <!-- Buyer Info -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Buyer Information</h3>
                <div class="flex gap-2">
                    <a href="{{ route('buyers.edit', $buyer) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('buyers.destroy', $buyer) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-sm btn-danger"
                            data-confirm="Are you sure you want to delete buyer '{{ $buyer->name }}'? This will fail if they have active accounts."
                            data-confirm-title="Delete Buyer" data-confirm-btn="Delete Buyer">Delete</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="account-info-row mb-3">
                    <span class="account-info-label">Name</span>
                    <span class="account-info-value">{{ $buyer->name }}</span>
                </div>
                <div class="account-info-row mb-3">
                    <span class="account-info-label">Contact</span>
                    <span class="account-info-value">{{ $buyer->contact_info ?? '-' }}</span>
                </div>
                <div class="account-info-row mb-3">
                    <span class="account-info-label">Created</span>
                    <span class="account-info-value">{{ $buyer->created_at->format('M j, Y') }}</span>
                </div>
                @if($buyer->notes)
                    <div class="account-info-row">
                        <span class="account-info-label">Notes</span>
                        <span class="account-info-value">{{ $buyer->notes }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Stats -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Account Stats</h3>
            </div>
            <div class="card-body">
                <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div class="stat-card success">
                        <div class="stat-value">{{ $buyer->currentAccounts->count() }}</div>
                        <div class="stat-label">Active Accounts</div>
                    </div>
                    <div class="stat-card info">
                        <div class="stat-value">{{ $buyer->accountHistory->count() }}</div>
                        <div class="stat-label">Total History</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Accounts -->
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Current Accounts ({{ $buyer->currentAccounts->count() }})</h3>
        </div>
        <div class="card-body">
            @if($buyer->currentAccounts->count() > 0)
                <div class="account-grid">
                    @foreach($buyer->currentAccounts as $account)
                        @include('components.account-card', ['account' => $account, 'showActions' => true])
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <div class="empty-state-text">No active accounts for this buyer.</div>
                </div>
            @endif
        </div>
    </div>

    <!-- Account History -->
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Account History</h3>
        </div>
        <div class="card-body">
            @if($buyer->accountHistory->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Account</th>
                            <th>Plan</th>
                            <th>Started</th>
                            <th>Ended</th>
                            <th>Order ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($buyer->accountHistory as $history)
                            <tr>
                                <td>
                                    <a href="{{ route('accounts.show', $history->account) }}">{{ $history->account->email }}</a>
                                </td>
                                <td>{{ $history->plan_type?->label() ?? 'N/A' }}</td>
                                <td>{{ $history->started_at?->format('M j, Y') }}</td>
                                <td>{{ $history->ended_at?->format('M j, Y') ?? 'Current' }}</td>
                                <td>{{ $history->order_id ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <div class="empty-state-text">No account history.</div>
                </div>
            @endif
        </div>
    </div>
@endsection