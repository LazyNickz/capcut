@extends('layouts.app')

@section('title', 'Mother Accounts')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <div></div>
        <a href="{{ route('mothers.create') }}" class="btn btn-primary">🏠 Create Mother Account</a>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('mothers.index') }}" method="GET" class="flex flex-wrap gap-3 items-center">
                <div>
                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">🔍 Filter</button>
                <a href="{{ route('mothers.index') }}" class="btn btn-secondary">Clear</a>
            </form>
        </div>
    </div>

    <!-- Mothers Table -->
    <div class="card">
        <div class="card-body">
            @if($mothers->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Accounts</th>
                            <th>Time Remaining</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mothers as $mother)
                            <tr>
                                <td><strong>{{ $mother->name }}</strong></td>
                                <td>
                                    <span class="status-badge status-{{ $mother->status->value }}">
                                        {{ $mother->status->label() }}
                                    </span>
                                </td>
                                <td>
                                    <span class="{{ $mother->accounts_count >= 28 ? 'text-warning' : '' }}">
                                        {{ $mother->accounts_count }} / 30
                                    </span>
                                </td>
                                <td>
                                    @if($mother->status->value === 'active' || $mother->status->value === 'expiring')
                                        <span class="countdown {{ $mother->status->value === 'expiring' ? 'urgent' : '' }}">
                                            {{ $mother->time_remaining }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $mother->created_at->format('M j, Y') }}</td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('mothers.show', $mother) }}" class="btn btn-sm btn-secondary">View</a>
                                        @if($mother->status->value === 'active' || $mother->status->value === 'expiring')
                                            <form action="{{ route('mothers.ban', $mother) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    data-confirm="SECURITY ALERT: Banning mother account '{{ $mother->name }}' will immediately flag ALL its active accounts for emergency transfer. This action is critical. Proceed?"
                                                    data-confirm-title="Ban Mother Account"
                                                    data-confirm-btn="🚫 Confirm Ban">Ban</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $mothers->withQueryString()->links('components.pagination') }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">🏠</div>
                    <div class="empty-state-text">No mother accounts found.</div>
                    <a href="{{ route('mothers.create') }}" class="btn btn-primary">Create First Mother Account</a>
                </div>
            @endif
        </div>
    </div>
@endsection