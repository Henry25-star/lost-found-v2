@extends('layouts.app')
@section('title','My Reports')
@section('content')
<div class="section-head">
    <div><span class="eyebrow">YOUR ACTIVITY</span>
        <h1>My Reports</h1>
    </div><a class="btn" href="{{ route('items.create') }}">＋ New Report</a>
</div>
<div class="panel table-wrap">
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Type</th>
                <th>Date</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)<tr>
                <td>{{ $item->name }}</td>
                <td>{{ ucfirst($item->type) }}</td>
                <td>{{ $item->event_date->format('M d, Y') }}</td>
                <td><span class="status {{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                <td><a href="{{ route('items.show',$item) }}">View</a></td>
            </tr>@empty<tr>
                <td colspan="5">You have not submitted any reports.</td>
            </tr>@endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $items->links() }}</div>
@endsection