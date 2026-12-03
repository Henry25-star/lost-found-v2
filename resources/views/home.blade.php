@extends('layouts.app')
@section('title','Home')
@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Together, we find what's lost ♥</span>
        <h1><span>Lost & Found</span><br>System</h1>
        <p>Report lost items, find what you're looking for, and help return belongings to their owners.</p>
        <form action="{{ route('items.index') }}" class="searchbar"><input name="q" placeholder="Search items..."><button class="btn">⌕ Search Items</button></form>
        <a class="btn outline" href="{{ route('items.create') }}">＋ Report Lost / Found</a>
    </div>
    <div class="hero-art">
        <div class="box-art"><span>?</span></div>
        <div class="bubble b1">🎒</div>
        <div class="bubble b2">🔑</div>
        <div class="bubble b3">📱</div>
    </div>
</section>
<div class="section-head">
    <div><span class="eyebrow">RECENTLY ADDED</span>
        <h2>Recently Added Items</h2>
    </div><a href="{{ route('items.index') }}" class="text-link">View all →</a>
</div>
<div class="item-grid">
    @forelse($items as $item)
    <article class="item-card">
        <a href="{{ route('items.show',$item) }}" class="item-photo">
            @if($item->image)<img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->name }}">@else<div class="placeholder">📦</div>@endif
            <span class="status {{ $item->type }}">{{ ucfirst($item->type) }}</span>
        </a>
        <div class="item-info">
            <h3>{{ $item->name }}</h3>
            <p>{{ $item->category?->name ?? 'Other' }} · {{ $item->location }}</p><small>{{ $item->event_date->format('M d, Y') }}</small><a class="details-link" href="{{ route('items.show',$item) }}">View Details →</a>
        </div>
    </article>
    @empty
    <div class="empty">No approved reports yet. Be the first to report an item.</div>
    @endforelse
</div>
<section class="callout">
    <h2>Lost something? Found something?</h2>
    <p>Every report brings an item one step closer to home.</p><a class="btn" href="{{ route('items.create') }}">＋ Submit a Report</a>
</section>
@endsection