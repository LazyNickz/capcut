@extends('layouts.app')

@section('title', 'Activity Logs')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admins.index') }}" class="btn btn-secondary">← Back to Admins</a>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admins.logs') }}" method="GET" class="flex flex-wrap gap-3 items-center">
                <div>
                    <input type="text" name="action" class="form-control" placeholder="Filter by action..."
                        value="{{ request('action') }}">
                </div>
                <div>
                    <select name="admin_id" class="form-control">
                        <option value="">All Admins</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" {{ request('admin_id') == $admin->id ? 'selected' : '' }}>
                                {{ $admin->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">🔍 Filter</button>
                <a href="{{ route('admins.logs') }}" class="btn btn-secondary">Clear</a>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($logs->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Admin</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>IP Address</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td>{{ $log->admin?->name ?? 'System' }}</td>
                                <td><code>{{ $log->action }}</code></td>
                                <td>{{ Str::limit($log->description, 60) }}</td>
                                <td>{{ $log->ip_address }}</td>
                                <td>{{ $log->created_at->format('M j, Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $logs->withQueryString()->links('components.pagination') }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <div class="empty-state-text">No activity logs found.</div>
                </div>
            @endif
        </div>
    </div>
@endsection