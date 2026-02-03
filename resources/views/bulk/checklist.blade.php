@extends('layouts.app')

@section('title', 'Bulk Remove TikTok IDs')

@section('content')
    <div class="mb-4">
        <a href="{{ route('bulk.index') }}" class="btn btn-secondary">← Back to Bulk Operations</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📋 TikTok ID Removal Checklist</h3>
        </div>
        <div class="card-body">
            <div class="alert alert-warning mb-4">
                <strong>⚠️ Instructions:</strong> Check each TikTok ID after removing it from the mother account. Once all
                IDs are removed, you can safely move these accounts to cooldown.
            </div>

            <table class="w-full mb-4">
                <thead>
                    <tr>
                        <th style="width: 40px;">Done</th>
                        <th>Email</th>
                        <th>TikTok ID</th>
                        <th>Copy</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($accounts as $account)
                        <tr id="row-{{ $account->id }}">
                            <td>
                                <input type="checkbox" class="form-check-input" onchange="toggleRow({{ $account->id }}, this)">
                            </td>
                            <td class="account-email">{{ $account->email }}</td>
                            <td><code class="tiktok-id">{{ $account->tiktok_id }}</code></td>
                            <td>
                                <button type="button" class="copy-btn"
                                    onclick="copyToClipboard('{{ $account->tiktok_id }}', this)">📋 Copy</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex gap-3">
                <form action="{{ route('bulk.cooldown') }}" method="POST">
                    @csrf
                    @foreach($accounts as $account)
                        <input type="hidden" name="account_ids[]" value="{{ $account->id }}">
                    @endforeach
                    <button type="submit" class="btn btn-warning btn-lg"
                        onclick="return confirm('All TikTok IDs removed? Move all to cooldown?')">
                        ❄️ Move All to Cooldown
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function toggleRow(id, checkbox) {
                const row = document.getElementById('row-' + id);
                if (checkbox.checked) {
                    row.style.opacity = '0.5';
                    row.style.textDecoration = 'line-through';
                } else {
                    row.style.opacity = '1';
                    row.style.textDecoration = 'none';
                }
            }
        </script>
    @endpush
@endsection