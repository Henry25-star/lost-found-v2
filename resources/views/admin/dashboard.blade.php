@extends('layouts.app')
@section('title','Admin Dashboard')
@section('content')
<div class="section-head">
    <div><span class="eyebrow">ADMINISTRATION</span>
        <h1>Dashboard</h1>
        <p>Welcome back, {{ auth()->user()->name }}!</p>
    </div>
</div>
<!-- change logo -->
<div class="stats-grid">
    <div class="stat-card"><span>▣</span><strong>{{ $stats['lost'] }}</strong><small>Lost Items</small></div>
    <div class="stat-card"><span>✓</span><strong>{{ $stats['found'] }}</strong><small>Found Items</small></div>
    <div class="stat-card"><span>♟</span><strong>{{ $stats['reports'] }}</strong><small>Total Reports</small></div>
    <div class="stat-card"><span>↻</span><strong>{{ $stats['returned'] }}</strong><small>Returned Items</small></div>
</div>
<div class="panel table-wrap">
    <div class="section-head">
        <h2>Recent Reports</h2><span class="muted">Registered users: {{ $stats['users'] }}</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Reporter</th>
                <th>Type</th>
                <th>Status</th>
                <th>Update status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)<tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ ucfirst($item->type) }}</td>
                <td><span class="status {{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                <td>
                    <form method="POST" action="{{ route('admin.items.status',$item) }}" class="inline">@csrf @method('PATCH')<select name="status">
                            <option value="pending" @selected($item->status==='pending')>Pending</option>
                            <option value="approved" @selected($item->status==='approved')>Approved</option>
                            <option value="returned" @selected($item->status==='returned')>Returned</option>
                            <option value="rejected" @selected($item->status==='rejected')>Rejected</option>
                        </select><button class="small-btn">Save</button></form>
                </td>
            </tr>@endforeach
        </tbody>
    </table>
</div>
<div class="panel table-wrap">
    <h2>Recent Claims</h2>
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Claimed by</th>
                <th>Message</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($claims as $claim)<tr>
                <td>{{ $claim->item->name }}</td>
                <td>{{ $claim->user->name }}</td>
                <td>{{ \Illuminate\Support\Str::limit($claim->message,55) }}</td>
                <td>{{ ucfirst($claim->status) }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.claims.update',$claim) }}" class="inline">@csrf @method('PATCH')<select name="status">
                            <option value="pending">Pending</option>
                            <option value="approved">Approve</option>
                            <option value="rejected">Reject</option>
                        </select><button class="small-btn">Save</button></form>
                </td>
            </tr>@empty<tr>
                <td colspan="5">No claims submitted.</td>
            </tr>@endforelse
        </tbody>
    </table>
</div>
@endsection