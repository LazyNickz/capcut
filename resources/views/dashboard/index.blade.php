@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats Overview -->
    <div class="stats-grid">
        <div class="stat-card danger">
            <div class="stat-value">{{ $emergencyTransferAccounts->count() }}</div>
            <div class="stat-label">🚨 Emergency Transfers</div>
        </div>
        <div class="stat-card warning">
            <div class="stat-value">{{ $transferDueAccounts->count() }}</div>
            <div class="stat-label">🔄 Transfer Due</div>
        </div>
        <div class="stat-card success">
            <div class="stat-value">{{ $activeCount }}</div>
            <div class="stat-label">✅ Active Accounts</div>
        </div>
        <div class="stat-card info">
            <div class="stat-value">{{ $rawCount }}</div>
            <div class="stat-label">📦 Raw Inventory</div>
        </div>
    </div>

    <!-- Emergency Transfers (HIGHEST PRIORITY) -->
    @if($emergencyTransferAccounts->count() > 0)
        <div class="priority-section">
            <div class="priority-header">
                <div class="priority-icon critical">🚨</div>
                <h2 class="priority-title">Emergency Transfer Required</h2>
                <span class="priority-count">{{ $emergencyTransferAccounts->count() }}</span>
            </div>

            <div class="account-grid">
                @foreach($emergencyTransferAccounts as $account)
                    @include('components.account-card', ['account' => $account, 'showActions' => true])
                @endforeach
            </div>
        </div>
    @endif

    <!-- Transfer Due Today -->
    @if($transferDueAccounts->count() > 0)
        <div class="priority-section">
            <div class="priority-header">
                <div class="priority-icon high">🔄</div>
                <h2 class="priority-title">Transfer Due</h2>
                <span class="priority-count">{{ $transferDueAccounts->count() }}</span>
            </div>

            <div class="account-grid">
                @foreach($transferDueAccounts as $account)
                    @include('components.account-card', ['account' => $account, 'showActions' => true])
                @endforeach
            </div>
        </div>
    @endif

    <!-- Expired Accounts -->
    @if($expiredAccounts->count() > 0)
        <div class="priority-section">
            <div class="priority-header">
                <div class="priority-icon high">⛔</div>
                <h2 class="priority-title">Expired - Needs TikTok Removal</h2>
                <span class="priority-count">{{ $expiredAccounts->count() }}</span>
            </div>

            <div class="card">
                <div class="card-body">
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th>Email</th>
                                <th>TikTok ID</th>
                                <th>Mother</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expiredAccounts as $account)
                                <tr>
                                    <td>{{ $account->email }}</td>
                                    <td>
                                        <code>{{ $account->tiktok_id }}</code>
                                        <button class="copy-btn" onclick="copyToClipboard('{{ $account->tiktok_id }}', this)">📋
                                            Copy</button>
                                    </td>
                                    <td>{{ $account->motherAccount?->name ?? 'N/A' }}</td>
                                    <td>
                                        <form action="{{ route('accounts.cooldown', $account) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning"
                                                onclick="return confirm('Mark as cooldown? Make sure TikTok ID is removed first.')">
                                                Move to Cooldown
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Mothers Expiring Soon -->
    @if($expiringMothers->count() > 0)
        <div class="priority-section">
            <div class="priority-header">
                <div class="priority-icon medium">⏰</div>
                <h2 class="priority-title">Mothers Expiring Soon (24h)</h2>
                <span class="priority-count">{{ $expiringMothers->count() }}</span>
            </div>

            <div class="card">
                <div class="card-body">
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Accounts</th>
                                <th>Expires In</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expiringMothers as $mother)
                                <tr>
                                    <td><strong>{{ $mother->name }}</strong></td>
                                    <td>{{ $mother->accounts_count }} / 30</td>
                                    <td>
                                        <span class="countdown urgent">{{ $mother->time_remaining }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('mothers.show', $mother) }}" class="btn btn-sm btn-secondary">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Quick Stats Bottom -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $cooldownCount }}</div>
            <div class="stat-label">❄️ In Cooldown</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $activeMothersCount }}</div>
            <div class="stat-label">🏠 Active Mothers</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $expiredAccounts->count() }}</div>
            <div class="stat-label">⛔ Awaiting Removal</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $alerts['total'] }}</div>
            <div class="stat-label">🔔 Pending Alerts</div>
        </div>
    </div>

    <!-- All Clear Message -->
    @if($emergencyTransferAccounts->count() === 0 && $transferDueAccounts->count() === 0 && $expiredAccounts->count() === 0 && $expiringMothers->count() === 0)
        <div class="card">
            <div class="card-body empty-state">
                <div class="empty-state-icon">✅</div>
                <div class="empty-state-text">All caught up! No urgent actions required.</div>
                <a href="{{ route('accounts.index') }}" class="btn btn-primary">View All Accounts</a>
            </div>
        </div>
    @endif
@endsection