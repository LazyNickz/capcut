@extends('layouts.app')

@section('title', 'Database Backups')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <div></div>
        <form action="{{ route('backups.create') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-primary">💾 Create Backup</button>
        </form>
    </div>

    <div class="card">
        <div class="card-body">
            @if($backups->count() > 0)
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Filename</th>
                            <th>Size</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($backups as $backup)
                            <tr>
                                <td><code>{{ $backup->filename }}</code></td>
                                <td>{{ $backup->file_size }}</td>
                                <td>{{ $backup->created_at->format('M j, Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('backups.download', $backup) }}" class="btn btn-sm btn-secondary">📥
                                        Download</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">💾</div>
                    <div class="empty-state-text">No backups yet.</div>
                    <form action="{{ route('backups.create') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary">Create First Backup</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection