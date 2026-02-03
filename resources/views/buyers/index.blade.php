@extends('layouts.app')

@section('title', 'Buyers')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <div></div>
        <a href="{{ route('buyers.create') }}" class="btn btn-primary">🛒 Add Buyer</a>
    </div>

    <!-- Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('buyers.index') }}" method="GET" class="flex gap-3 items-center">
                <input type="text" name="search" class="form-control" placeholder="Search by name..."
                    value="{{ request('search') }}" style="max-width: 300px;">
                <button type="submit" class="btn btn-secondary">🔍 Search</button>
                <a href="{{ route('buyers.index') }}" class="btn btn-secondary">Clear</a>
            </form>
        </div>
    </div>

    <!-- Buyers Table -->
    <div class="card">
        <div class="card-body">
            @if($buyers->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Active Accounts</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($buyers as $buyer)
                            <tr>
                                <td><strong>{{ $buyer->name }}</strong></td>
                                <td>{{ $buyer->contact_info ?? '-' }}</td>
                                <td>{{ $buyer->current_accounts_count }}</td>
                                <td>{{ $buyer->created_at->format('M j, Y') }}</td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('buyers.show', $buyer) }}" class="btn btn-sm btn-secondary">View</a>
                                        <a href="{{ route('buyers.edit', $buyer) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $buyers->withQueryString()->links('components.pagination') }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">🛒</div>
                    <div class="empty-state-text">No buyers found.</div>
                    <a href="{{ route('buyers.create') }}" class="btn btn-primary">Add First Buyer</a>
                </div>
            @endif
        </div>
    </div>
@endsection