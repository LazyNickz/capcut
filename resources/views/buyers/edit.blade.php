@extends('layouts.app')

@section('title', 'Edit Buyer')

@section('content')
    <div class="mb-4">
        <a href="{{ route('buyers.show', $buyer) }}" class="btn btn-secondary">← Back to Buyer</a>
    </div>

    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3 class="card-title">✏️ Edit Buyer</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('buyers.update', $buyer) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $buyer->name) }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="contact_info" class="form-label">Contact Info</label>
                    <input type="text" name="contact_info" id="contact_info" class="form-control"
                        value="{{ old('contact_info', $buyer->contact_info) }}">
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control"
                        rows="3">{{ old('notes', $buyer->notes) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">💾 Save Changes</button>
            </form>
        </div>
    </div>
@endsection