@extends('layouts.app')

@section('title', 'Bulk Operations')

@section('content')
    @if(session('bulk_errors'))
        <div class="alert alert-warning mb-4">
            <strong>Some operations failed:</strong>
            <ul class="mt-2">
                @foreach(session('bulk_errors') as $error)
                    <li>Account #{{ $error['account_id'] }}: {{ $error['error'] }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Bulk Transfer -->
    @if($transferDueAccounts->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">🔄 Bulk Transfer</h3>
                <span class="priority-count">{{ $transferDueAccounts->count() }} pending</span>
            </div>
            <div class="card-body">
                <form action="{{ route('bulk.transfer') }}" method="POST" id="bulk-transfer-form">
                    @csrf

                    <div class="mb-4">
                        <label class="form-check mb-2">
                            <input type="checkbox" id="select-all-transfer" class="form-check-input"
                                onchange="toggleAll('transfer')">
                            <span><strong>Select All</strong></span>
                        </label>
                    </div>

                    <table class="w-full mb-4">
                        <thead>
                            <tr>
                                <th style="width: 40px;"></th>
                                <th>Email</th>
                                <th>TikTok ID</th>
                                <th>Status</th>
                                <th>Current Mother</th>
                                <th>Buyer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transferDueAccounts as $account)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="account_ids[]" value="{{ $account->id }}"
                                            class="form-check-input transfer-checkbox">
                                    </td>
                                    <td>{{ $account->email }}</td>
                                    <td><code>{{ $account->tiktok_id }}</code></td>
                                    <td>
                                        <span class="status-badge status-{{ str_replace('_', '-', $account->status->value) }}">
                                            {{ $account->status->label() }}
                                        </span>
                                    </td>
                                    <td>{{ $account->motherAccount?->name ?? 'N/A' }}</td>
                                    <td>{{ $account->currentBuyer?->name ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="flex gap-3 items-center flex-wrap">
                        <div>
                            <select name="mother_account_id" class="form-control" required>
                                <option value="">Select target mother...</option>
                                @foreach($availableMothers as $mother)
                                    <option value="{{ $mother->id }}">
                                        {{ $mother->name }} ({{ 30 - $mother->current_accounts_count }}/30 slots)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <select name="transfer_reason" class="form-control">
                                <option value="mother_expired">Mother Expired</option>
                                <option value="mother_expiring">Mother Expiring</option>
                                <option value="optimization">Optimization</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-primary"
                            data-confirm="Are you sure you want to transfer all selected accounts to the new mother?"
                            data-confirm-title="Confirm Bulk Transfer" data-confirm-btn="🔄 Transfer Selected"
                            data-confirm-type="primary">
                            🔄 Transfer Selected
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Bulk Expire / Cooldown -->
    @if($expiredAccounts->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">❄️ Bulk Move to Cooldown</h3>
                <span class="priority-count">{{ $expiredAccounts->count() }} expired</span>
            </div>
            <div class="card-body">
                <div class="alert alert-warning mb-4">
                    ⚠️ <strong>Important:</strong> Make sure TikTok IDs are removed before moving to cooldown!
                </div>

                <form action="{{ route('bulk.cooldown') }}" method="POST" id="bulk-cooldown-form">
                    @csrf

                    <div class="mb-4">
                        <label class="form-check mb-2">
                            <input type="checkbox" id="select-all-cooldown" class="form-check-input"
                                onchange="toggleAll('cooldown')">
                            <span><strong>Select All</strong></span>
                        </label>
                    </div>

                    <table class="w-full mb-4">
                        <thead>
                            <tr>
                                <th style="width: 40px;"></th>
                                <th>Email</th>
                                <th>TikTok ID</th>
                                <th>Mother</th>
                                <th>Copy TikTok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expiredAccounts as $account)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="account_ids[]" value="{{ $account->id }}"
                                            class="form-check-input cooldown-checkbox">
                                    </td>
                                    <td>{{ $account->email }}</td>
                                    <td><code>{{ $account->tiktok_id }}</code></td>
                                    <td>{{ $account->motherAccount?->name ?? 'N/A' }}</td>
                                    <td>
                                        <button type="button" class="copy-btn"
                                            onclick="copyToClipboard('{{ $account->tiktok_id }}', this)">📋 Copy</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <button type="button" class="btn btn-warning"
                        data-confirm="Move all selected accounts to cooldown? Please ensure TikTok IDs have been removed first!"
                        data-confirm-title="Confirm Bulk Cooldown" data-confirm-btn="❄️ Move to Cooldown"
                        data-confirm-type="warning">
                        ❄️ Move to Cooldown
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- Empty State -->
    @if($transferDueAccounts->count() === 0 && $expiredAccounts->count() === 0)
        <div class="card">
            <div class="card-body empty-state">
                <div class="empty-state-icon">✅</div>
                <div class="empty-state-text">No pending bulk operations!</div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        function toggleAll(type) {
            const checkboxes = document.querySelectorAll('.' + type + '-checkbox');
            const selectAll = document.getElementById('select-all-' + type);
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
        }
    </script>
@endpush