@extends('layouts.app')

@section('title', 'Account Details')

@section('content')
    <div class="mb-4">
        <a href="{{ route('accounts.index') }}" class="btn btn-secondary">← Back to Accounts</a>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
        <!-- Account Info Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Account Information</h3>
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
                    <span class="account-info-label">Password</span>
                    <span class="account-info-value">
                        <code>{{ $account->password }}</code>
                        <button class="copy-btn" onclick="copyToClipboard('{{ $account->password }}', this)">📋
                            Copy</button>
                    </span>
                </div>
                <div class="account-info-row mb-3">
                    <span class="account-info-label">TikTok ID</span>
                    <span class="account-info-value">
                        <code>{{ $account->tiktok_id }}</code>
                        <button class="copy-btn" onclick="copyToClipboard('{{ $account->tiktok_id }}', this)">📋
                            Copy</button>
                    </span>
                </div>
                @if($account->plan_type)
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Plan</span>
                        <span class="account-info-value">{{ $account->plan_type->label() }}</span>
                    </div>
                @endif
                @if($account->countdown)
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Time Remaining</span>
                        <span class="countdown {{ $account->plan_expires_at?->diffInHours(now()) < 24 ? 'urgent' : '' }}">
                            ⏱️ {{ $account->countdown }}
                        </span>
                    </div>
                @endif
                @if($account->plan_expires_at)
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Expires At</span>
                        <span class="account-info-value">{{ $account->plan_expires_at->format('M j, Y H:i') }}</span>
                    </div>
                @endif
            </div>
            <div class="card-footer">
                <div class="flex flex-wrap gap-2">
                    @if($account->status->value === 'raw')
                        <a href="{{ route('accounts.activate', $account) }}" class="btn btn-success">🚀 Activate</a>
                    @endif
                    @if(in_array($account->status->value, ['active', 'transfer_due', 'emergency_transfer']))
                        <a href="{{ route('accounts.transfer', $account) }}" class="btn btn-primary"
                            data-confirm="Ready to transfer '{{ $account->email }}' to a new mother account?"
                            data-confirm-title="Initiate Transfer" data-confirm-btn="🔄 Start Transfer"
                            data-confirm-type="primary">🔄 Transfer</a>
                        <form action="{{ route('accounts.expire', $account) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="button" class="btn btn-danger"
                                data-confirm="Are you sure you want to mark this account as expired? This will end the current plan."
                                data-confirm-title="Expire Account" data-confirm-btn="⛔ Expire Now">⛔ Expire</button>
                        </form>
                    @endif
                    @if($account->status->value === 'expired')
                        <form action="{{ route('accounts.cooldown', $account) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-warning">❄️ Move to Cooldown</button>
                        </form>
                    @endif
                    @if($account->status->value === 'cooldown')
                        <a href="{{ route('accounts.extend', $account) }}" class="btn btn-success">➕ Extend</a>
                        <form action="{{ route('accounts.return-to-raw', $account) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary">📦 Return to Raw</button>
                        </form>
                    @endif

                    <form action="{{ route('accounts.destroy', $account) }}" method="POST"
                        style="display:inline; margin-left: auto;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger"
                            data-confirm="PERMANENT ACTION: This will completely remove the account '{{ $account->email }}' from the database and all its history. There is no undo."
                            data-confirm-title="Delete Account Permanently" data-confirm-btn="🗑️ Delete Forever">🗑️
                            Delete</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mother Account Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Mother Account</h3>
            </div>
            <div class="card-body">
                @if($account->motherAccount)
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Name</span>
                        <span class="account-info-value">
                            <a
                                href="{{ route('mothers.show', $account->motherAccount) }}">{{ $account->motherAccount->name }}</a>
                        </span>
                    </div>
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Status</span>
                        <span class="status-badge status-{{ $account->motherAccount->status->value }}">
                            {{ $account->motherAccount->status->label() }}
                        </span>
                    </div>
                    @if($account->motherAccount->expires_at)
                        <div class="account-info-row mb-3">
                            <span class="account-info-label">Expires</span>
                            <span class="account-info-value">{{ $account->motherAccount->time_remaining }}</span>
                        </div>
                    @endif
                    @if($account->transfer_due_at)
                        <div class="account-info-row mb-3">
                            <span class="account-info-label">Transfer Due</span>
                            <span
                                class="account-info-value text-warning">{{ $account->transfer_due_at->format('M j, Y H:i') }}</span>
                        </div>
                    @endif
                @else
                    <p class="text-muted">Not assigned to any mother account.</p>
                @endif
            </div>
        </div>

        <!-- Current Buyer Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Current Buyer</h3>
            </div>
            <div class="card-body">
                @if($account->currentBuyer)
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Name</span>
                        <span class="account-info-value">
                            <a href="{{ route('buyers.show', $account->currentBuyer) }}">{{ $account->currentBuyer->name }}</a>
                        </span>
                    </div>
                    @if($account->order_id)
                        <div class="account-info-row mb-3">
                            <span class="account-info-label">Order ID</span>
                            <span class="account-info-value">{{ $account->order_id }}</span>
                        </div>
                    @endif
                    @if($account->receipt_reference)
                        <div class="account-info-row mb-3">
                            <span class="account-info-label">Receipt</span>
                            <span class="account-info-value">{{ $account->receipt_reference }}</span>
                        </div>
                    @endif
                @else
                    <p class="text-muted">No buyer assigned.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Buyer History -->
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Buyer History</h3>
        </div>
        <div class="card-body">
            @if($account->buyerHistory->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Buyer</th>
                            <th>Plan</th>
                            <th>Started</th>
                            <th>Ended</th>
                            <th>Order ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($account->buyerHistory as $history)
                            <tr>
                                <td>{{ $history->buyer->name }}</td>
                                <td>{{ $history->plan_type?->label() ?? 'N/A' }}</td>
                                <td>{{ $history->started_at?->format('M j, Y') }}</td>
                                <td>{{ $history->ended_at?->format('M j, Y') ?? 'Current' }}</td>
                                <td>{{ $history->order_id ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted text-center">No buyer history.</p>
            @endif
        </div>
    </div>

    <!-- Transfer History -->
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Transfer History</h3>
        </div>
        <div class="card-body">
            @if($account->transfers->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Reason</th>
                            <th>By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($account->transfers as $transfer)
                            <tr>
                                <td>{{ $transfer->transferred_at?->format('M j, Y H:i') ?? '-' }}</td>
                                <td>{{ $transfer->fromMother?->name ?? 'N/A' }}</td>
                                <td>{{ $transfer->toMother->name }}</td>
                                <td>{{ $transfer->transfer_reason_label }}</td>
                                <td>{{ $transfer->transferredBy?->name ?? 'System' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted text-center">No transfer history.</p>
            @endif
        </div>
    </div>

    <!-- Status History -->
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Status History</h3>
        </div>
        <div class="card-body">
            @if($account->statusHistory->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Reason</th>
                            <th>By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($account->statusHistory as $history)
                            <tr>
                                <td>{{ $history->changed_at?->format('M j, Y H:i') ?? $history->created_at?->format('M j, Y H:i') ?? '-' }}
                                </td>
                                <td>{{ ucfirst($history->from_status) }}</td>
                                <td>{{ ucfirst($history->to_status) }}</td>
                                <td>{{ $history->reason ?? '-' }}</td>
                                <td>{{ $history->admin?->name ?? 'System' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted text-center">No status history.</p>
            @endif
        </div>
    </div>
@endsection