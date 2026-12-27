@extends('admin.layout')
@section('title', 'მიმოხილვა • ICETECH')

@section('content')
@php
    $stats = [
        ['products', 'box-seam', 'პროდუქტი', \App\Models\Product::count()],
        ['categories', 'collection', 'კატეგორია', \App\Models\Category::count()],
        ['reviews', 'chat-left-text', 'შეფასება', \App\Models\Review::count()],
        ['blog', 'journal-text', 'სტატია', \App\Models\BlogPost::count()],
    ];
@endphp
<div class="admin-heading">
    <h1>მიმოხილვა</h1>
    <div class="dashboard-actions d-flex gap-2 flex-wrap">
        <a class="btn btn-light" href="{{ route('admin.invoices.create') }}"><i class="bi bi-receipt"></i>ახალი ინვოისი</a>
        <a class="btn btn-primary" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg"></i>ახალი პროდუქტი</a>
    </div>
</div>
<div class="admin-stats">
    @foreach($stats as [$key, $icon, $label, $count])
        <a href="{{ route('admin.' . $key . '.index') }}">
            <i class="bi bi-{{ $icon }}"></i>
            <span>{{ $label }}<strong>{{ number_format($count) }}</strong></span>
            <i class="bi bi-arrow-up-right"></i>
        </a>
    @endforeach
</div>
<div class="dashboard-grid">
    <section class="admin-panel">
        <header>
            <h2>ბოლო პროდუქტები</h2>
            <a href="{{ route('admin.products.index') }}">ყველა <i class="bi bi-arrow-right"></i></a>
        </header>
        @forelse(\App\Models\Product::latest()->limit(6)->get() as $product)
            <a href="{{ route('admin.products.edit', $product) }}" class="recent-product">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="">
                @else
                    <i class="bi bi-box-seam"></i>
                @endif
                <span>{{ $product->name }}<small>{{ $product->created_at?->format('d.m.Y') }} @unless($product->is_visible) · დამალულია @endunless</small></span>
                <span class="availability {{ $product->in_stock ? '' : 'unavailable' }}">{{ $product->in_stock ? 'მარაგშია' : 'ამოწურულია' }}</span>
                <strong>₾ {{ number_format($product->price, 2) }}</strong>
                <i class="bi bi-pencil" aria-label="რედაქტირება"></i>
            </a>
        @empty
            <p class="p-4 text-muted">პროდუქტები ჯერ არ არის დამატებული.</p>
        @endforelse
    </section>
    <section class="admin-panel">
        <header>
            <h2>ბოლო შეფასებები</h2>
            <a href="{{ route('admin.reviews.index') }}">ყველა <i class="bi bi-arrow-right"></i></a>
        </header>
        @forelse(\App\Models\Review::latest()->limit(5)->get() as $review)
            <div class="recent-review">
                <strong>{{ $review->author_name }}</strong>
                <span><i class="bi bi-star-fill"></i> {{ $review->rating }}/5</span>
                <p>{{ Str::limit($review->content, 76) }}</p>
                <small>{{ $review->created_at?->format('d.m.Y') }} · {{ $review->is_approved ? 'დამტკიცებული' : 'ელოდება დამტკიცებას' }}</small>
            </div>
        @empty
            <p class="p-4 text-muted">შეფასებები ჯერ არ არის.</p>
        @endforelse
    </section>
</div>
<section class="banner-shortcut">
    <a href="{{ route('admin.slides.index') }}"><i class="bi bi-images"></i>მთავარი გვერდის ბანერები</a>
    <a class="btn btn-light" href="{{ route('admin.slides.create') }}"><i class="bi bi-plus-lg"></i>ახალი სლაიდი</a>
</section>
@endsection
