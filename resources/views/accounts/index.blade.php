@extends('layouts.app')

@section('title', 'All Accounts')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <div></div>
        <a href="{{ route('accounts.import') }}" class="btn btn-primary">📥 Import Raw Accounts</a>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('accounts.index') }}" method="GET" class="flex flex-wrap gap-3 items-center">
                <div>
                    <input type="text" name="search" class="form-control" placeholder="Search email or TikTok ID..."
                        value="{{ request('search') }}" style="min-width: 250px;">
                </div>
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
                <div>
                    <select name="mother_id" class="form-control">
                        <option value="">All Mothers</option>
                        @foreach($mothers as $mother)
                            <option value="{{ $mother->id }}" {{ request('mother_id') == $mother->id ? 'selected' : '' }}>
                                {{ $mother->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">🔍 Filter</button>
                <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Clear</a>
            </form>
        </div>
    </div>

    <!-- Accounts Grid -->
    @if($accounts->count() > 0)
        <div class="account-grid">
            @foreach($accounts as $account)
                @include('components.account-card', ['account' => $account, 'showActions' => true])
            @endforeach
        </div>

        <div class="mt-4">
            {{ $accounts->withQueryString()->links('components.pagination') }}
        </div>
    @else
        <div class="card">
            <div class="card-body empty-state">
                <div class="empty-state-icon">📭</div>
                <div class="empty-state-text">No accounts found.</div>
                <a href="{{ route('accounts.import') }}" class="btn btn-primary">Import Raw Accounts</a>
            </div>
        </div>
    @endif
@endsection