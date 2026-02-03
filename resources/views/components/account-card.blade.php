<div class="account-card">
    <div class="account-card-header">
        <div>
            <div class="account-email">{{ $account->email }}</div>
            @if($account->currentBuyer)
                <small class="text-muted">{{ $account->currentBuyer->name }}</small>
            @endif
        </div>
        <span class="status-badge status-{{ str_replace('_', '-', $account->status->value) }}">
            {{ $account->status->label() }}
        </span>
    </div>

    <div class="account-card-body">
        <div class="account-info-row">
            <span class="account-info-label">TikTok ID</span>
            <span class="account-info-value">
                <code>{{ $account->tiktok_id }}</code>
                <button class="copy-btn" onclick="copyToClipboard('{{ $account->tiktok_id }}', this)">📋 Copy</button>
            </span>
        </div>

        @if($account->plan_type)
            <div class="account-info-row">
                <span class="account-info-label">Plan</span>
                <span class="account-info-value">{{ $account->plan_type->label() }}</span>
            </div>
        @endif

        @if($account->countdown)
            <div class="account-info-row">
                <span class="account-info-label">Countdown</span>
                <span
                    class="countdown {{ $account->plan_expires_at?->diffInHours(now()) < 24 ? 'urgent' : ($account->plan_expires_at?->diffInDays(now()) < 3 ? 'warning' : '') }}">
                    ⏱️ {{ $account->countdown }}
                </span>
            </div>
        @endif

        @if($account->motherAccount)
            <div class="account-info-row">
                <span class="account-info-label">Mother</span>
                <span class="account-info-value">
                    <a href="{{ route('mothers.show', $account->motherAccount) }}">
                        {{ $account->motherAccount->name }}
                    </a>
                </span>
            </div>
        @endif

        @if($account->transfer_due_at)
            <div class="account-info-row">
                <span class="account-info-label">Transfer Due</span>
                <span class="account-info-value text-warning">
                    {{ $account->transfer_due_at->format('M j, H:i') }}
                </span>
            </div>
        @endif
    </div>

    @if(isset($showActions) && $showActions)
        <div class="account-card-actions">
            <a href="{{ route('accounts.show', $account) }}" class="btn btn-sm btn-secondary">View</a>

            @if(in_array($account->status->value, ['active', 'transfer_due', 'emergency_transfer']))
                <a href="{{ route('accounts.transfer', $account) }}" class="btn btn-sm btn-primary"
                    data-confirm="Do you want to initiate a transfer for account '{{ $account->email }}'?"
                    data-confirm-title="Initiate Transfer" data-confirm-btn="🔄 Start Transfer"
                    data-confirm-type="primary">Transfer</a>
            @endif

            @if($account->status->value === 'active')
                <form action="{{ route('accounts.expire', $account) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="button" class="btn btn-sm btn-danger"
                        data-confirm="Are you sure you want to mark '{{ $account->email }}' as expired?"
                        data-confirm-title="Expire Account" data-confirm-btn="⛔ Expire Now">Expire</button>
                </form>
            @endif

            @if($account->status->value === 'expired')
                <form action="{{ route('accounts.cooldown', $account) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-warning">Cooldown</button>
                </form>
            @endif

            @if($account->status->value === 'cooldown')
                <a href="{{ route('accounts.extend', $account) }}" class="btn btn-sm btn-success">Extend</a>
                <form action="{{ route('accounts.return-to-raw', $account) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-secondary">Return to Raw</button>
                </form>
            @endif

            @if($account->status->value === 'raw')
                <a href="{{ route('accounts.activate', $account) }}" class="btn btn-sm btn-success">Activate</a>
            @endif
        </div>
    @endif
</div>