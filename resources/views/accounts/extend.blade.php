@extends('layouts.app')

@section('title', 'Extend Account')

@section('content')
    <div class="mb-4">
        <a href="{{ route('accounts.show', $account) }}" class="btn btn-secondary">← Back to Account</a>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
        <!-- Account Summary Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Account to Extend</h3>
                <span class="status-badge status-cooldown">COOLDOWN</span>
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
                @if($account->previous_plan_type)
                    <div class="account-info-row mb-3">
                        <span class="account-info-label">Previous Plan</span>
                        <span class="account-info-value">{{ $account->previous_plan_type }}</span>
                    </div>
                @endif
                @if($account->cooldown_started_at)
                    <div class="account-info-row">
                        <span class="account-info-label">In Cooldown Since</span>
                        <span class="account-info-value">{{ $account->cooldown_started_at->format('M j, Y H:i') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Extend Form -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">➕ Extend with New Plan</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('accounts.extend.store', $account) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="plan_type" class="form-label">New Plan Type *</label>
                        <select name="plan_type" id="plan_type" class="form-control" required>
                            <option value="">Select a plan...</option>
                            @foreach($planTypes as $plan)
                                <option value="{{ $plan->value }}">{{ $plan->label() }} ({{ $plan->days() }} days)</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="mother_account_id" class="form-label">Mother Account *</label>
                        <select name="mother_account_id" id="mother_account_id" class="form-control" required>
                            <option value="">Select a mother account...</option>
                            @foreach($mothers as $mother)
                                <option value="{{ $mother['id'] }}" {{ $mother['available_slots'] === 0 ? 'disabled' : '' }}>
                                    {{ $mother['name'] }}
                                    ({{ $mother['available_slots'] }}/30 slots)
                                    - {{ $mother['time_remaining'] }}
                                    @if($mother['is_expiring']) ⚠️ EXPIRING SOON @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="my-4" style="border-color: var(--border-color);">

                    <div class="form-group">
                        <label for="buyer_id" class="form-label">New Buyer (Optional)</label>
                        <select name="buyer_id" id="buyer_id" class="form-control">
                            <option value="">Same buyer / No buyer</option>
                            @foreach($buyers as $buyer)
                                <option value="{{ $buyer->id }}">{{ $buyer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="order_id" class="form-label">Order ID</label>
                        <input type="text" name="order_id" id="order_id" class="form-control" placeholder="e.g., ORD-12345">
                    </div>

                    <div class="form-group">
                        <label for="receipt_reference" class="form-label">Receipt Reference</label>
                        <textarea name="receipt_reference" id="receipt_reference" class="form-control" rows="2"
                            placeholder="Payment reference or notes"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-full">➕ Extend Account</button>
                </form>
            </div>
        </div>
    </div>
@endsection