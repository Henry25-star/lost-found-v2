@extends('layouts.app')
@section('title','Browse Items')
@section('content')
<div class="page-heading"><span class="eyebrow">COMMUNITY ITEMS</span>
    <h1>Browse Lost & Found Items</h1>
    <p>Search reports and help reunite belongings with their owners.</p>
</div>
<form class="filters" method="GET"><input name="q" value="{{ request('q') }}" placeholder="Search by item name...">
    <select name="type">
        <option value="">All types</option>
        <option value="lost" @selected(request('type')==='lost' )>Lost</option>
        <option value="found" @selected(request('type')==='found' )>Found</option>
    </select>
    <select name="category">
        <option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category')==$category->id)>{{ $category->name }}</option>@endforeach
    </select>
    <button class="btn">Search</button>
</form>
<div class="item-grid">
    @forelse($items as $item)
    <article class="item-card"><a href="{{ route('items.show',$item) }}" class="item-photo">@if($item->image)<img src="{{ asset('storage/'.$item->image) }}" alt="">@else<div class="placeholder">📦</div>@endif<span class="status {{ $item->type }}">{{ ucfirst($item->type) }}</span></a>
        <div class="item-info">
            <h3>{{ $item->name }}</h3>
            <p>{{ $item->category?->name ?? 'Other' }} · {{ $item->location }}</p><small>{{ $item->event_date->format('M d, Y') }}</small><a class="details-link" href="{{ route('items.show',$item) }}">View Details →</a>
        </div>
    </article>
    @empty
    <div class="empty">No items match your search.</div>@endforelse</div>
<div class="pagination">{{ $items->links() }}</div>
@endsection