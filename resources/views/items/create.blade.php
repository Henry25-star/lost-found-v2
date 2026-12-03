@extends('layouts.app')
@section('title','Report an Item')
@section('content')
<div class="form-wrap">
    <div class="page-heading"><span class="eyebrow">HELP THE COMMUNITY</span>
        <h1>Report Lost or Found Item</h1>
        <p>Share accurate details so the item can be returned to its owner.</p>
    </div>
    <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="panel form-grid">@csrf
        <label>Report type *<select name="type" required>
                <option value="lost">I lost an item</option>
                <option value="found">I found an item</option>
            </select>
        </label>
        <label>Item name *<input name="name" required value="{{ old('name') }}" placeholder="e.g. Black backpack"></label>
        <label>Category<select name="category_id">
                <option value="">Select category</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach
            </select>
        </label>
        <label>Date lost / found *<input type="date" name="event_date" required value="{{ old('event_date') }}" max="{{ date('Y-m-d') }}"></label>
        <label>Location *<input name="location" required value="{{ old('location') }}" placeholder="e.g. Library, Main Gate"></label>
        <label>Contact phone<input name="contact_phone" value="{{ old('contact_phone',auth()->user()->phone) }}" placeholder="Your phone number"></label>
        <label class="full">Item photo<input type="file" name="image" accept="image/*"><small>JPG, PNG or WEBP. Maximum 4 MB.</small></label>
        <label class="full">Description<textarea name="description" rows="4" placeholder="Describe the item, identifying marks, or where it was seen...">{{ old('description') }}</textarea></label>
        <div class="full">
            <button class="btn">➤ Submit Report</button>
        </div>
    </form>
</div>
@endsection