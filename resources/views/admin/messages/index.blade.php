@extends('layouts.admin')

@section('title', 'Contact Messages — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Inquiries</span>
        <h1 class="heading-lg" style="margin-top:6px;">Contact <em>Messages.</em></h1>
    </div>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>From</th>
            <th>Subject &amp; Message</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($messages as $msg)
            <tr>
                <td>
                    <strong>{{ $msg->name }}</strong><br>
                    <small style="color:var(--ink-muted);">{{ $msg->email }}</small><br>
                    <small style="color:var(--ink-muted);">{{ $msg->phone }}</small>
                </td>
                <td>
                    <strong>{{ $msg->subject }}</strong>
                    <p style="margin:6px 0 0;color:var(--ink-muted);font-size:13px;">{{ $msg->message }}</p>
                </td>
                <td>{{ ucfirst($msg->status) }}</td>
                <td>
                    <form action="{{ route('admin.messages.status', $msg) }}" method="POST" style="margin-bottom:6px;">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="form-control" style="padding:6px 10px;font-size:12px;">
                            <option value="new" {{ $msg->status === 'new' ? 'selected' : '' }}>New</option>
                            <option value="read" {{ $msg->status === 'read' ? 'selected' : '' }}>Read</option>
                            <option value="replied" {{ $msg->status === 'replied' ? 'selected' : '' }}>Replied</option>
                        </select>
                    </form>
                    <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Delete message?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:none;border:none;color:var(--danger);font-size:12px;cursor:pointer;">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" style="color:var(--ink-muted);">No contact messages yet.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
