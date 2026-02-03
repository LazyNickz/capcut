@extends('layouts.app')

@section('title', 'Daily Tasks')

@section('content')
<div class="flex justify-between items-center mb-4">
    <div></div>
    <form action="{{ route('alerts.refresh') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-secondary">🔄 Refresh</button>
    </form>
</div>

@if($alerts->count() > 0)
    @php
        $grouped = $alerts->groupBy(fn($a) => $a->priority->value);
    @endphp
    
    @foreach(['critical', 'high', 'medium', 'low'] as $priority)
        @if(isset($grouped[$priority]))
        <div class="priority-section">
            <div class="priority-header">
                <div class="priority-icon {{ $priority }}">
                    @switch($priority)
                        @case('critical') 🚨 @break
                        @case('high') ⚠️ @break
                        @case('medium') ℹ️ @break
                        @default 📝
                    @endswitch
                </div>
                <h2 class="priority-title">{{ ucfirst($priority) }} Priority</h2>
                <span class="priority-count">{{ $grouped[$priority]->count() }}</span>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th style="width: 40px;"></th>
                                <th>Type</th>
                                <th>Message</th>
                                <th>Related</th>
                                <th>Age</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($grouped[$priority] as $alert)
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input task-checkbox" data-id="{{ $alert->id }}">
                                </td>
                                <td>{{ $alert->type->label() }}</td>
                                <td>{{ $alert->message }}</td>
                                <td>
                                    @if($alert->alertable)
                                        @if($alert->alertable_type === 'App\\Models\\Account')
                                            <a href="{{ route('accounts.show', $alert->alertable) }}">{{ $alert->alertable->email }}</a>
                                        @elseif($alert->alertable_type === 'App\\Models\\MotherAccount')
                                            <a href="{{ route('mothers.show', $alert->alertable) }}">{{ $alert->alertable->name }}</a>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $alert->created_at->diffForHumans() }}</td>
                                <td>
                                    <form action="{{ route('alerts.resolve', $alert) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">✓ Done</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    @endforeach
@else
    <div class="card">
        <div class="card-body empty-state">
            <div class="empty-state-icon">✅</div>
            <div class="empty-state-text">All tasks completed! Nothing pending.</div>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
@endif
@endsection
