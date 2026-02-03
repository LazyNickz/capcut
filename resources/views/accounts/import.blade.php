@extends('layouts.app')

@section('title', 'Import Raw Accounts')

@section('content')
    <div class="mb-4">
        <a href="{{ route('accounts.index') }}" class="btn btn-secondary">← Back to Accounts</a>
    </div>

    <div class="card" style="max-width: 800px;">
        <div class="card-header">
            <h3 class="card-title">📥 Import Raw Accounts</h3>
        </div>
        <div class="card-body">
            <div class="alert alert-info mb-4">
                <strong>Format:</strong> One account per line. Use tab, comma, or pipe to separate fields.
                <br><code>email | password | tiktok_id</code>
            </div>

            @if(session('import_errors'))
                <div class="alert alert-warning mb-4">
                    <strong>Import Errors:</strong>
                    <ul class="mt-2">
                        @foreach(session('import_errors') as $error)
                            <li>{{ $error['email'] ?? 'Unknown' }}: {{ $error['error'] }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('accounts.import.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="accounts_data" class="form-label">Paste Account Data</label>
                    <textarea name="accounts_data" id="accounts_data" class="form-control" rows="15" placeholder="user1@email.com	password123	tiktok123
    user2@email.com	password456	tiktok456
    user3@email.com,password789,tiktok789" required>{{ old('accounts_data') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn btn-primary btn-lg">📥 Import Accounts</button>
                    <button type="button" class="btn btn-secondary"
                        onclick="document.getElementById('accounts_data').value = ''">Clear</button>
                </div>
            </form>
        </div>
    </div>
@endsection