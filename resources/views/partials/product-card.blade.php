@php
    $image = $product->image ? asset('storage/' . $product->image) : asset('images/og-welcome-image.png');
    $country = strtolower($product->supplier_country ?? '');
@endphp
<div class="position-relative h-100">
    <a href="{{ route('products.show', $product->slug) }}" class="product-card card h-100">
        <div class="product-image-box">
            @include('partials.condition-badge', ['condition' => $product->condition])
            <img src="{{ $image }}" alt="" class="product-card-image" loading="lazy" width="300" height="300">
        </div>
        <div class="product-card-info">
            @if($country)
                <div class="product-card-country">
                    <img src="https://flagcdn.com/w40/{{ $country }}.png" alt="" loading="lazy" width="20" height="15">
                    <span>{{ strtoupper($country) }}</span>
                </div>
            @endif
            <h3 class="product-card-title">{{ $product->name }}</h3>
            <div class="product-card-footer">
                <p class="product-card-price">₾ {{ number_format($product->price, 2) }}</p>
                <i class="bi bi-arrow-right-circle-fill product-card-arrow"></i>
            </div>
        </div>
    </a>
    <button class="btn-compare" type="button" onclick="compareToggle(this)"
            data-id="{{ $product->id }}" data-slug="{{ $product->slug }}"
            data-name="{{ $product->name }}" data-image="{{ $image }}"
            data-price="{{ number_format($product->price, 2) }}"
            title="შედარებაში დამატება">
        <i class="bi bi-arrow-left-right"></i>
    </button>
</div>
