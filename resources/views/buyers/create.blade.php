@extends('layouts.app')

@section('title', 'Add Buyer')

@section('content')
    <div class="mb-4">
        <a href="{{ route('buyers.index') }}" class="btn btn-secondary">← Back to Buyers</a>
    </div>

    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3 class="card-title">🛒 Add New Buyer</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('buyers.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Buyer name..."
                        value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label for="contact_info" class="form-label">Contact Info</label>
                    <input type="text" name="contact_info" id="contact_info" class="form-control"
                        placeholder="Email, phone, or social media..." value="{{ old('contact_info') }}">
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3"
                        placeholder="Any notes about this buyer...">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">🛒 Add Buyer</button>
            </form>
        </div>
    </div>
@endsection