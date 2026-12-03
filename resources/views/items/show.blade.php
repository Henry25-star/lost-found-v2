@extends('layouts.app')
@section('title',$item->name)
@section('content')
<a class="back-link" href="{{ route('items.index') }}">← Back to items</a>
<div class="detail-layout panel">
    <div>@if($item->image)<img class="detail-image" src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->name }}">@else
    <div class="detail-placeholder">📦</div>@endif</div>
    <div class="detail-copy"><span class="status {{ $item->type }}">{{ ucfirst($item->type) }}</span>
        <h1>{{ $item->name }}</h1>
        <p class="meta">📍 {{ $item->location }}</p>
        <p class="meta">▦ {{ $item->event_date->format('M d, Y') }}</p>
        <p>{{ $item->description ?: 'No additional description provided.' }}</p>
        <hr>
        <h3>Additional Information</h3>
        <p>Category: {{ $item->category?->name ?? 'Other' }}</p>
        <p>Reported by: {{ $item->user->name }}</p>
        @if($item->type==='found' && auth()->check() && auth()->id()!==$item->user_id)
        <form method="POST" action="{{ route('claims.store',$item) }}" class="claim-form">@csrf
            <label>Why is this item yours?
                <textarea name="message" required minlength="10" rows="3" placeholder="Describe proof of ownership..."></textarea>
            </label>
            <button class="btn">Submit Claim</button>
        </form>
        @elseif($item->type==='lost')<p class="muted">If you found this item, please contact the reporter through the information they provided.</p>@endif
    </div>
</div>
@endsection