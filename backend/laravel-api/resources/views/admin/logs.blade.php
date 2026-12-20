@extends('layouts.app')

@section('title', 'System Audit Logs · Administrator')

@section('header')
    <div>
        <h1>Administrator · System Audit Logs</h1>
        <p>Complete chronological audit trail of authentication, role changes, and module CRUD actions</p>
    </div>
    <span class="badge badge-admin">Admin-Only Visibility</span>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Audit Log Records ({{ $logs->count() }})</h2>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Log ID</th>
                    <th>User / Actor</th>
                    <th>Action</th>
                    <th>Table</th>
                    <th>Record ID</th>
                    <th>Details</th>
                    <th>IP Address</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="mono">#{{ $log->log_id }}</td>
                        <td>
                            <strong>{{ $log->user->name ?? 'System' }}</strong>
                            @if ($log->user)
                                <div><span class="badge badge-{{ $log->user->role }}">{{ $log->user->role }}</span></div>
                            @endif
                        </td>
                        <td><span class="badge badge-employee">{{ $log->action }}</span></td>
                        <td class="mono">{{ $log->table_name }}</td>
                        <td class="mono">#{{ $log->record_id }}</td>
                        <td>{{ $log->details }}</td>
                        <td class="mono">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                        <td style="color: var(--muted); font-size: 12px;">{{ $log->created_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--muted);">No audit logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

