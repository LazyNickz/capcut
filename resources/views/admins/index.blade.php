@extends('layouts.app')

@section('title', 'Admin Management')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <div></div>
        <div class="flex gap-2">
            <a href="{{ route('admins.logs') }}" class="btn btn-secondary">📋 Activity Logs</a>
            <a href="{{ route('admins.create') }}" class="btn btn-primary">👤 Add Admin</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($admins->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                            <tr>
                                <td><strong>{{ $admin->name }}</strong></td>
                                <td>{{ $admin->email }}</td>
                                <td>{{ $admin->role->label() }}</td>
                                <td>
                                    @if($admin->is_active)
                                        <span class="status-badge status-active">Active</span>
                                    @else
                                        <span class="status-badge status-banned">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $admin->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('admins.edit', $admin) }}" class="btn btn-sm btn-secondary">Edit</a>
                                        @if($admin->id !== auth()->guard('admin')->id())
                                            <form action="{{ route('admins.toggle', $admin) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="button"
                                                    class="btn btn-sm {{ $admin->is_active ? 'btn-danger' : 'btn-success' }}"
                                                    data-confirm="Are you sure you want to {{ $admin->is_active ? 'deactivate' : 'reactivate' }} admin '{{ $admin->name }}'?"
                                                    data-confirm-title="{{ $admin->is_active ? 'Deactivate' : 'Reactivate' }} Admin"
                                                    data-confirm-btn="{{ $admin->is_active ? 'Confirm Deactivation' : 'Confirm Activation' }}"
                                                    data-confirm-type="{{ $admin->is_active ? 'danger' : 'success' }}">
                                                    {{ $admin->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $admins->links('components.pagination') }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">👥</div>
                    <div class="empty-state-text">No admins found.</div>
                </div>
            @endif
        </div>
    </div>
@endsection