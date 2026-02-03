@extends('layouts.app')

@section('title', 'Create Mother Account')

@section('content')
    <div class="mb-4">
        <a href="{{ route('mothers.index') }}" class="btn btn-secondary">← Back to Mother Accounts</a>
    </div>

    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3 class="card-title">🏠 Create New Mother Account</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('mothers.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="e.g., Mother Account #1"
                        value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Notes (Optional)</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3"
                        placeholder="Any notes about this mother account...">{{ old('notes') }}</textarea>
                </div>

                <div class="alert alert-info mb-4">
                    <strong>ℹ️ Mother Account Lifespan:</strong> 7 days from creation.
                    <br>This account can hold up to 30 child accounts.
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">🏠 Create Mother Account</button>
            </form>
        </div>
    </div>
@endsection