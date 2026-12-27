@if($items->isNotEmpty())
<section class="product-strip {{ $variant }}-products-section" aria-labelledby="{{ $variant }}-heading">
    <div class="strip-header">
        <h2 id="{{ $variant }}-heading">{{ $heading }}</h2>
        <div class="strip-actions">
            <a class="strip-all" href="{{ $allUrl }}">ყველა <i class="bi bi-arrow-up-right"></i></a>
            <div class="strip-buttons" hidden>
                <button type="button" class="{{ $variant }}-control-prev" aria-label="წინა პროდუქტები" aria-controls="{{ $variant }}-items">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="{{ $variant }}-control-next" aria-label="შემდეგი პროდუქტები" aria-controls="{{ $variant }}-items">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
    <div class="strip-track" id="{{ $variant }}-items">
        @foreach($items as $item)
            <div class="strip-item">
                @include('partials.product-card', ['product' => $item])
            </div>
        @endforeach
    </div>
</section>
@endif
