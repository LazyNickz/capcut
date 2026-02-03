@extends('layouts.app')

@section('title', 'Add Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admins.index') }}" class="btn btn-secondary">← Back to Admins</a>
    </div>

    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3 class="card-title">👤 Add New Admin</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admins.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password *</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password *</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                        required>
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">Role *</label>
                    <select name="role" id="role" class="form-control" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->value }}">{{ $role->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">👤 Create Admin</button>
            </form>
        </div>
    </div>
@endsection