@extends('layouts.app')

@section('title', $mother->name)

@section('content')
    <div class="mb-4">
        <a href="{{ route('mothers.index') }}" class="btn btn-secondary">← Back to Mother Accounts</a>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
        <!-- Mother Info Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Mother Account Details</h3>
                <form action="{{ route('mothers.destroy', $mother) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-sm btn-danger"
                        data-confirm="Are you sure you want to delete mother account '{{ $mother->name }}'? This will fail if there are any accounts attached to it."
                        data-confirm-title="Delete Mother Account" data-confirm-btn="Delete Account">Delete</button>
                </form>
            </div>
            <div class="card-body">
                <div class="account-info-row mb-3">
                    <span class="account-info-label">Name</span>
                    <span class="account-info-value">{{ $mother->name }}</span>
                </div>
                <div class="account-info-row mb-3">
                    <span class="account-info-label">Accounts</span>
                    <span class="account-info-value">{{ $mother->accounts->count() }} / 30</span>
                </div>
                <div class="account-info-row mb-3">
                    <span class="account-info-label">Created</span>
                    <span class="account-info-value">{{ $mother->created_at->format('M j, Y H:i') }}</span>
                </div>
                @if($mother->expires_at)
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Expires</span>
                        <span class="account-info-value">{{ $mother->expires_at->format('M j, Y H:i') }}</span>
                    </div>
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Time Remaining</span>
                        <span class="countdown {{ $mother->status->value === 'expiring' ? 'urgent' : '' }}">
                            ⏱️ {{ $mother->time_remaining }}
                        </span>
                    </div>
                @endif
                @if($mother->notes)
                    <div class="account-info-row">
                        <span class="account-info-label">Notes</span>
                        <span class="account-info-value">{{ $mother->notes }}</span>
                    </div>
                @endif
            </div>
            <div class="card-footer">
                @if(in_array($mother->status->value, ['active', 'expiring']))
                    <form action="{{ route('mothers.ban', $mother) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="button" class="btn btn-danger"
                            data-confirm="SECURITY ALERT: Banning '{{ $mother->name }}' will immediately flag ALL its active accounts for emergency transfer. Proceed?"
                            data-confirm-title="Ban Mother Account" data-confirm-btn="🚫 Confirm Ban">
                            🚫 Ban Mother Account
                        </button>
                    </form>
                    <span class="status-badge status-{{ $mother->status->value }}" style="margin-left: auto;">
                        {{ $mother->status->label() }}
                    </span>
                @endif
                @if($mother->status->value === 'expired')
                    <form action="{{ route('mothers.archive', $mother) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="button" class="btn btn-secondary"
                            data-confirm="Archive mother account '{{ $mother->name }}'? This will move it to history."
                            data-confirm-title="Archive Mother Account" data-confirm-btn="📦 Archive"
                            data-confirm-type="secondary">
                            📦 Archive
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Account Stats</h3>
            </div>
            <div class="card-body">
                @php
                    $active = $mother->accounts->where('status.value', 'active')->count();
                    $transferDue = $mother->accounts->where('status.value', 'transfer_due')->count();
                    $emergency = $mother->accounts->where('status.value', 'emergency_transfer')->count();
                @endphp
                <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div class="stat-card success">
                        <div class="stat-value">{{ $active }}</div>
                        <div class="stat-label">Active</div>
                    </div>
                    <div class="stat-card warning">
                        <div class="stat-value">{{ $transferDue }}</div>
                        <div class="stat-label">Transfer Due</div>
                    </div>
                    <div class="stat-card danger">
                        <div class="stat-value">{{ $emergency }}</div>
                        <div class="stat-label">Emergency</div>
                    </div>
                    <div class="stat-card info">
                        <div class="stat-value">{{ 30 - $mother->accounts->count() }}</div>
                        <div class="stat-label">Free Slots</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Child Accounts -->
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Child Accounts ({{ $mother->accounts->count() }})</h3>
        </div>
        <div class="card-body">
            @if($mother->accounts->count() > 0)
                <div class="account-grid">
                    @foreach($mother->accounts as $account)
                        @include('components.account-card', ['account' => $account, 'showActions' => true])
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <div class="empty-state-text">No accounts attached to this mother.</div>
                </div>
            @endif
        </div>
    </div>
@endsection