@extends('layouts.app')

@section('title', 'Edit Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admins.index') }}" class="btn btn-secondary">← Back to Admins</a>
    </div>

    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3 class="card-title">✏️ Edit Admin</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admins.update', $admin) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $admin->name) }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" name="email" id="email" class="form-control"
                        value="{{ old('email', $admin->email) }}" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">Role *</label>
                    <select name="role" id="role" class="form-control" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->value }}" {{ $admin->role->value === $role->value ? 'selected' : '' }}>
                                {{ $role->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $admin->is_active ? 'checked' : '' }}>
                        <span>Active</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">💾 Save Changes</button>
            </form>
        </div>
    </div>
@endsection