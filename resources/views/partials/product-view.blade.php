@php
    $bc = [['label' => 'პროდუქცია', 'url' => route('products')]];
    if ($product->category?->slug) {
        $bc[] = ['label' => $product->category->name, 'url' => route('category.products', $product->category->slug)];
    }
    $bc[] = ['label' => $product->name, 'url' => ''];

    $images = collect([$product->image])->merge($product->images->pluck('image'))
        ->filter()->unique()->map(fn ($path) => asset('storage/' . $path))->values();
    $baseImage = $images->first() ?? asset('images/og-welcome-image.png');
    $groups = config('catalog.variants') ? $product->variantGroups() : [];
    $defaults = collect($groups)->map(fn ($group) => $group['options'][0]);
    $defaultPhoto = $defaults->pluck('image')->filter()->first();
    $mainImage = $defaultPhoto ? asset('storage/'.$defaultPhoto) : $baseImage;
    if (!$images->contains($mainImage)) {
        $images->prepend($mainImage);
    }
    $message = 'გამარჯობა, მაინტერესებს ' . $product->name;
    $choices = $defaults->map(fn ($option, $index) => $groups[$index]['name'] . ': ' . $option['name'])->implode(', ');
    $variantText = $choices !== '' ? ' — ' . $choices : '';
    $country = strtoupper($product->supplier_country ?? '');
@endphp

@include('partials.breadcrumb', ['crumbs' => $bc])

<section class="product-overview" aria-labelledby="product-name">
    <div class="product-gallery">
        <button type="button" class="photo-stage" aria-label="ფოტოს გადიდება" aria-haspopup="dialog">
            <img id="productMainImage" src="{{ $mainImage }}" alt="{{ $product->name }}" fetchpriority="high">
            <span class="photo-expand"><i class="bi bi-arrows-fullscreen"></i></span>
        </button>
        @if($images->count() > 1)
            <div class="product-gallery-thumbs">
                @foreach($images as $src)
                    <button type="button" class="gallery-thumb" data-src="{{ $src }}"
                            aria-label="ფოტო {{ $loop->iteration }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        <img src="{{ $src }}" alt="" loading="lazy">
                    </button>
                @endforeach
            </div>
        @endif
        <dialog class="photo-dialog" aria-label="{{ $product->name }}">
            <button type="button" class="photo-close" aria-label="დახურვა" autofocus><i class="bi bi-x-lg"></i></button>
            <img alt="{{ $product->name }}">
            @if($images->count() > 1)
                <button type="button" class="photo-prev" aria-label="წინა ფოტო"><i class="bi bi-chevron-left"></i></button>
                <button type="button" class="photo-next" aria-label="შემდეგი ფოტო"><i class="bi bi-chevron-right"></i></button>
            @endif
        </dialog>
    </div>

    <div class="product-info-panel">
        <div class="product-context">
            @if($product->category?->slug)
                <a href="{{ route('category.products', $product->category->slug) }}">{{ $product->category->name }}</a>
            @endif
            <span><i class="bi bi-eye"></i> {{ number_format($product->views_count ?? 0) }} ნახვა</span>
        </div>
        <h1 id="product-name" class="product-title">{{ $product->name }}</h1>
        <div class="product-meta">
            @if($country)
                <span class="product-origin"><img src="https://flagcdn.com/24x18/{{ strtolower($country) }}.png" width="20" height="15" alt="">
                    {{ config('countries.list')[$country] ?? $country }}</span>
            @endif
            @include('partials.condition-badge', ['condition' => $product->condition])
        </div>
        @foreach($groups as $groupIndex => $group)
            <fieldset class="product-variants">
                <legend>{{ $group['name'] }}</legend>
                @foreach($group['options'] as $option)
                    <label>
                        <input class="visually-hidden" type="radio" name="variant_{{ $groupIndex }}" value="{{ $option['name'] }}"
                               data-group="{{ $group['name'] }}" data-photo="{{ $option['image'] ? asset('storage/'.$option['image']) : $baseImage }}"
                               @checked($loop->first)>
                        <span>
                            @if(!empty($option['hex']))
                                <i style="background-color: {{ $option['hex'] }}"></i>
                            @elseif($option['image'])
                                <img src="{{ asset('storage/'.$option['image']) }}" alt="" width="28" height="28">
                            @endif
                            {{ $option['name'] }}
                        </span>
                    </label>
                @endforeach
            </fieldset>
        @endforeach
        <div class="product-offer">
            <p class="product-price">₾ {{ number_format($product->price, 2) }}</p>
            <span class="stock-status {{ $product->in_stock ? '' : 'unavailable' }}">
                {{ $product->in_stock ? 'მარაგშია' : 'არ არის მარაგში' }}
            </span>
        </div>
        <div class="purchase-help">
            <a class="action-link" href="tel:+995511555888"><i class="bi bi-telephone"></i> 511 555 888</a>
            <a class="action-link" data-message="{{ $message }}" data-url="{{ request()->url() }}"
               href="https://wa.me/995511555888?text={{ rawurlencode($message . $variantText . ' ' . request()->url()) }}" rel="noopener" target="_blank"><i class="bi bi-whatsapp"></i> WhatsApp</a>
        </div>
        <div class="product-tools">
            <button class="btn-compare-full"
                onclick="compareToggle(this)"
                data-id="{{ $product->id }}"
                data-slug="{{ $product->slug }}"
                data-name="{{ $product->name }}"
                data-image="{{ $mainImage }}"
                data-price="{{ number_format($product->price, 2) }}"
                title="შედარებაში დამატება">
                <i class="bi bi-arrow-left-right me-2"></i>
                <span class="compare-btn-text">შედარებაში დამატება</span>
            </button>

            {{-- გაზიარების ღილაკები --}}
            <div class="social-share-buttons">
                <div class="share-buttons-container">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                       target="_blank" rel="noopener"
                       class="share-button facebook-share" title="გააზიარეთ Facebook-ზე">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($product->name . ' - ' . request()->url()) }}"
                       target="_blank" rel="noopener"
                       class="share-button whatsapp-share" title="გააზიარეთ WhatsApp-ზე">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://t.me/share/url?url={{ urlencode(request()->url()) }}&text={{ urlencode($product->name) }}"
                       target="_blank" rel="noopener"
                       class="share-button telegram-share" title="გააზიარეთ Telegram-ზე">
                        <i class="fab fa-telegram-plane"></i>
                    </a>
                    <button class="share-button copy-link" data-url="{{ request()->url() }}" title="ბმულის კოპირება">
                        <i class="fas fa-link"></i>
                    </button>
                </div>
            </div>
        </div>
        @if($product->video_link)
            <a href="{{ $product->video_link }}" target="_blank" rel="noopener" class="product-video-link">
                <i class="bi bi-play-circle"></i> ნახეთ პროდუქტის ვიდეო
            </a>
        @endif
    </div>
</section>

@if($product->features_text || $product->description)
    <div class="product-information">
        @if($product->features_text)
            <section>
                <h2>მახასიათებლები</h2>
                <dl class="specifications">
                    @foreach(explode("\n", $product->features_text) as $line)
                        @continue(!trim($line))
                        @php
                            [$name, $value] = str_contains($line, ':') ? explode(':', $line, 2) : ['', $line];
                        @endphp
                        <div>
                            @if(trim($name))<dt>{{ trim($name) }}</dt>@endif
                            <dd>{{ trim($value) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        @endif
        @if($product->description)
            <section>
                <h2>აღწერა</h2>
                <div class="product-description" id="product-description">
                    <div class="description-content">{!! $product->description !!}</div>
                </div>
                <button type="button" class="show-more-description" aria-expanded="false" aria-controls="product-description" hidden>
                    <span>კითხვის გაგრძელება</span> <i class="bi bi-chevron-down" aria-hidden="true"></i>
                </button>
            </section>
        @endif
    </div>
@endif

@if($similarProducts->isNotEmpty())
    @include('partials.product-slider', [
        'variant' => 'similar',
        'heading' => 'მსგავსი პროდუქტები',
        'allUrl' => $product->category?->slug ? route('category.products', $product->category->slug) : route('products'),
        'items' => $similarProducts,
    ])
@endif

{{-- =========================================
     შეფასებები
========================================= --}}
@php
    $starCounts     = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
    foreach ($productReviews as $r) { $starCounts[$r->rating] = ($starCounts[$r->rating] ?? 0) + 1; }
@endphp

{{-- Product structured data ერთიანად product_show.blade.php-შია (offers + features + reviews) --}}

<section class="product-reviews-section">
    <div>

        {{-- სექციის სათაური --}}
        <div class="prs-top">
            <h2 class="prs-heading">მომხმარებელთა შეფასებები</h2>
            @if($totalReviews > 0)
                <button class="prs-write-btn" data-bs-toggle="modal" data-bs-target="#productReviewModal">
                    <i class="bi bi-pencil-square me-2"></i>შეფასების დატოვება
                </button>
            @endif
        </div>

        @if($totalReviews > 0)
        {{-- რეიტინგის სარეზიუმე --}}
        <div class="prs-summary">
            <div class="prs-summary-score">
                <div class="prs-big-num">{{ number_format($avgRating, 1) }}</div>
                <div class="prs-big-stars">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= round($avgRating) ? 'bi-star-fill' : ($i - 0.5 <= $avgRating ? 'bi-star-half' : 'bi-star') }}"></i>
                    @endfor
                </div>
                <div class="prs-total-label">{{ $totalReviews }} შეფასება</div>
            </div>
            <div class="prs-summary-bars">
                @for($star = 5; $star >= 1; $star--)
                    @php $pct = $totalReviews > 0 ? round($starCounts[$star] / $totalReviews * 100) : 0; @endphp
                    <div class="prs-bar-row">
                        <span class="prs-bar-label">{{ $star }} <i class="bi bi-star-fill"></i></span>
                        <div class="prs-bar-track">
                            <div class="prs-bar-fill" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="prs-bar-count">{{ $starCounts[$star] }}</span>
                    </div>
                @endfor
            </div>
        </div>

        {{-- კომენტარების სია --}}
        <div class="prs-comments">
            @foreach($productReviews as $review)
            <div class="prs-comment">
                <div class="prs-comment-avatar">{{ mb_strtoupper(mb_substr($review->author_name, 0, 1)) }}</div>
                <div class="prs-comment-body">
                    <div class="prs-comment-header">
                        <strong class="prs-comment-name">{{ $review->author_name }}</strong>
                        <div class="prs-comment-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </div>
                        <span class="prs-comment-date">{{ $review->created_at->format('d M, Y') }}</span>
                    </div>
                    <p class="prs-comment-text">{{ $review->content }}</p>
                </div>
            </div>
            @endforeach
        </div>

        @else
        {{-- ცარიელი მდგომარეობა --}}
        <div class="prs-empty">
            <div class="prs-empty-icon"><i class="bi bi-chat-heart"></i></div>
            <p class="prs-empty-title">ჯერ შეფასება არ დატოვებულა</p>
            <p class="prs-empty-sub">გაუზიარეთ სხვებს თქვენი გამოცდილება ამ პროდუქტთან</p>
            <button class="prs-write-btn" data-bs-toggle="modal" data-bs-target="#productReviewModal">
                <i class="bi bi-pencil-square me-2"></i>პირველი შეფასება დატოვეთ
            </button>
        </div>
        @endif

    </div>
</section>

{{-- შეფასების Modal --}}
<div class="modal fade" id="productReviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content prs-modal-content">

            <div class="prs-modal-header">
                <div>
                    <h5 class="prs-modal-title"><i class="bi bi-star-fill me-2"></i>შეფასების დატოვება</h5>
                    <p class="prs-modal-sub">{{ $product->name }}</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="prs-modal-body">
                <div id="prsFormWrap">
                    <form id="prsAjaxForm" action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        {{-- ვარსკვლავები --}}
                        <div class="prs-modal-stars-wrap">
                            <p class="prs-modal-stars-label">შეარჩიეთ შეფასება</p>
                            <div class="modal-star-rating">
                                @for($s = 5; $s >= 1; $s--)
                                    <input type="radio" id="prating{{ $s }}" name="rating" value="{{ $s }}" {{ $s === 5 ? 'checked' : '' }}>
                                    <label for="prating{{ $s }}"><i class="bi bi-star-fill"></i></label>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="text" class="form-control prs-input"
                                   name="author_name" placeholder="თქვენი სახელი *" required>
                            <div class="invalid-feedback" id="prs_err_name"></div>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control prs-input"
                                   name="author_email" placeholder="ელ. ფოსტა (სურვილისამებრ, არ გამოჩნდება)">
                        </div>
                        <div class="mb-4">
                            <textarea class="form-control prs-input" name="content" rows="4"
                                      placeholder="გაგვიზიარეთ თქვენი გამოცდილება ამ პროდუქტთან... *" required></textarea>
                            <div class="invalid-feedback" id="prs_err_content"></div>
                        </div>

                        <button type="submit" class="prs-submit-btn" id="prsSubmitBtn">
                            <i class="bi bi-send me-2"></i>გაგზავნა
                        </button>
                    </form>
                </div>

                <div id="prsSuccess" class="prs-success-wrap" style="display:none;">
                    <div class="prs-success-icon">✅</div>
                    <h5 class="prs-success-title">გმადლობთ!</h5>
                    <p class="prs-success-text">თქვენი შეფასება მიღებულია და გამოქვეყნდება განხილვის შემდეგ.</p>
                    <button type="button" class="prs-write-btn" data-bs-dismiss="modal">დახურვა</button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
(function() {
    const form = document.getElementById('prsAjaxForm');
    if (!form) return;
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('prsSubmitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>იგზავნება...';
        form.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('[name=_token]').value },
                body: new FormData(form)
            });
            if (res.ok) {
                document.getElementById('prsFormWrap').style.display = 'none';
                document.getElementById('prsSuccess').style.display = 'flex';
            } else if (res.status === 422) {
                const data = await res.json();
                Object.entries(data.errors || {}).forEach(([field, msgs]) => {
                    const input = form.querySelector('[name="' + field + '"]');
                    if (input) {
                        input.classList.add('is-invalid');
                        const key = field.replace('author_', '');
                        const err = document.getElementById('prs_err_' + key);
                        if (err) err.textContent = msgs[0];
                    }
                });
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send me-2"></i>გაგზავნა';
            }
        } catch {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send me-2"></i>გაგზავნა';
        }
    });

    document.getElementById('productReviewModal')?.addEventListener('hidden.bs.modal', function() {
        document.getElementById('prsFormWrap').style.display = 'block';
        document.getElementById('prsSuccess').style.display = 'none';
        form.reset();
        const btn = document.getElementById('prsSubmitBtn');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send me-2"></i>გაგზავნა';
        form.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));
    });
})();
</script>
