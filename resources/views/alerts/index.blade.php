@extends('layouts.app')

@section('title', 'Alerts')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <div></div>
        <form action="{{ route('alerts.refresh') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-primary">🔄 Refresh Alerts</button>
        </form>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('alerts.index') }}" method="GET" class="flex flex-wrap gap-3 items-center">
                <div>
                    <select name="resolved" class="form-control">
                        <option value="">All Alerts</option>
                        <option value="0" {{ request('resolved') === '0' ? 'selected' : '' }}>Unresolved</option>
                        <option value="1" {{ request('resolved') === '1' ? 'selected' : '' }}>Resolved</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">🔍 Filter</button>
                <a href="{{ route('alerts.index') }}" class="btn btn-secondary">Clear</a>
            </form>
        </div>
    </div>

    <!-- Alerts -->
    <div class="card">
        <div class="card-body">
            @if($alerts->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Priority</th>
                            <th>Type</th>
                            <th>Message</th>
                            <th>Related</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alerts as $alert)
                            <tr class="{{ $alert->is_resolved ? 'text-muted' : '' }}">
                                <td>
                                    <span class="status-badge"
                                        style="background: var(--priority-{{ $alert->priority->value }})20; color: var(--priority-{{ $alert->priority->value }});">
                                        {{ $alert->priority->label() }}
                                    </span>
                                </td>
                                <td>{{ $alert->type->label() }}</td>
                                <td>{{ $alert->message }}</td>
                                <td>
                                    @if($alert->alertable)
                                        @if($alert->alertable_type === 'App\\Models\\Account')
                                            <a href="{{ route('accounts.show', $alert->alertable) }}">{{ $alert->alertable->email }}</a>
                                        @elseif($alert->alertable_type === 'App\\Models\\MotherAccount')
                                            <a href="{{ route('mothers.show', $alert->alertable) }}">{{ $alert->alertable->name }}</a>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $alert->created_at->diffForHumans() }}</td>
                                <td>
                                    @if(!$alert->is_resolved)
                                        <form action="{{ route('alerts.resolve', $alert) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">✓ Resolve</button>
                                        </form>
                                    @else
                                        <span class="text-muted">Resolved</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $alerts->withQueryString()->links('components.pagination') }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">🔔</div>
                    <div class="empty-state-text">No alerts found.</div>
                </div>
            @endif
        </div>
    </div>
@endsection