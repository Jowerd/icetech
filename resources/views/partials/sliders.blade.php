<section class="showroom carousel slide carousel-fade" id="mainCarousel" aria-label="კომერციული ტექნიკა">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img class="showroom-photo opening-photo" src="{{ asset('images/samz.webp') }}" alt="" fetchpriority="high">
            <div class="container showroom-copy">
                <span class="overline">პროფესიონალური ტექნიკა</span>
                <h1>აღჭურვილობა<br>თქვენი ბიზნესისთვის</h1>
                <p>კომერციული სამზარეულოსა და სავაჭრო სივრცის ტექნიკა ერთ ადგილას.</p>
                <div class="showroom-links">
                    <a class="action-link" href="{{ route('products') }}">კატალოგის ნახვა <i class="bi bi-arrow-right"></i></a>
                    <a class="text-link" href="{{ route('contact') }}">კონსულტაცია <i class="bi bi-arrow-up-right"></i></a>
                </div>
            </div>
        </div>
        @foreach($slides as $slide)
            <div class="carousel-item">
                <img class="showroom-photo" src="{{ $slide->image ? asset('storage/' . $slide->image) : asset('images/kitchen-hero.webp') }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                <div class="container showroom-copy">
                    <span class="overline">ICETECH</span>
                    <h2>{{ $slide->title }}</h2>
                    @if($slide->description)<p>{{ $slide->description }}</p>@endif
                    <div class="showroom-links">
                        <a class="action-link" href="{{ $slide->button_url ?: route('products') }}">
                            {{ $slide->button_text ?: 'კატალოგის ნახვა' }} <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @if($slides->isNotEmpty())
        <div class="container showroom-controls">
            <span data-slide-number>01</span>
            <div class="showroom-steps">
                @for($i = 0; $i <= $slides->count(); $i++)
                    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="{{ $i }}"
                        aria-label="სლაიდი {{ $i + 1 }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"></button>
                @endfor
            </div>
            <span>{{ sprintf('%02d', $slides->count() + 1) }}</span>
            <button type="button" class="hero-playback" aria-label="ავტომატური გადართვის შეჩერება">
                <i class="bi bi-pause-fill" aria-hidden="true"></i>
            </button>
            <button type="button" class="hero-prev" data-bs-target="#mainCarousel" data-bs-slide="prev" aria-label="წინა სლაიდი"><i class="bi bi-arrow-left"></i></button>
            <button type="button" class="hero-next" data-bs-target="#mainCarousel" data-bs-slide="next" aria-label="შემდეგი სლაიდი"><i class="bi bi-arrow-right"></i></button>
        </div>
    @endif
</section>

<div class="container home-content-wrap">
<section>
    <div class="section-header">
        <h2 class="section-title">კატეგორიები</h2>
        <div class="section-controls">
            <a href="{{ route('products') }}" class="section-more">ყველა პროდუქტი <i class="bi bi-arrow-up-right"></i></a>
            <div class="category-slider-controls">
                <button class="btn slider-ctrl category-control-prev" type="button" aria-label="წინა კატეგორია"><i class="bi bi-chevron-left"></i></button>
                <button class="btn slider-ctrl category-control-next" type="button" aria-label="შემდეგი კატეგორია"><i class="bi bi-chevron-right"></i></button>
            </div>
        </div>
    </div>
    <div class="category-slider-container">
        <div class="category-slider">
            @foreach($storeCategories as $category)
                <div class="category-slide">
                    <a class="department" href="{{ route('category.products', $category->slug) }}">
                        <span class="department-photo" aria-hidden="true">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="" loading="lazy">
                            @else
                                <i class="bi bi-box-seam"></i>
                            @endif
                        </span>
                        <h3>{{ $category->name }}</h3>
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.product-slider', [
    'variant' => 'popular',
    'heading' => 'პოპულარული',
    'allUrl' => route('products'),
    'items' => \App\Models\Product::whereNotNull('slug')->orderBy('views_count', 'desc')->take(8)->get(),
])

<aside class="project-help">
    <img src="{{ asset('images/kitchen-hero.webp') }}" alt="" loading="lazy">
    <div>
        <span class="overline">კონსულტაცია</span>
        <h2>გეგმავთ სამზარეულოს მოწყობას?</h2>
        <p>დაგეხმარებით თქვენი სივრცისა და ბიუჯეტის შესაბამისი ტექნიკის შერჩევაში.</p>
        <a href="{{ route('contact') }}" class="text-link">დაგვიკავშირდით <i class="bi bi-arrow-right"></i></a>
    </div>
</aside>

@include('partials.product-slider', [
    'variant' => 'newest',
    'heading' => 'ბოლოს დამატებული',
    'allUrl' => route('products'),
    'items' => \App\Models\Product::whereNotNull('slug')->orderBy('created_at', 'desc')->take(8)->get(),
])

<section class="home-reviews">
    <h2 class="section-title">მომხმარებელთა შეფასებები</h2>
    <div class="reviews-slider-container">
        <div class="reviews-slider">
            @foreach(\App\Models\Review::where('is_approved', true)->whereNull('product_id')->orderBy('created_at', 'desc')->take(10)->get() as $review)
                <div class="reviews-slide">
                    <div class="review-card">
                        {{-- ვარსკვლავები ზევით --}}
                        <div class="review-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </div>
                        {{-- ტექსტი --}}
                        <div class="review-content">
                            <p>{{ $review->content }}</p>
                        </div>
                        {{-- ავტორი ქვევით --}}
                        <div class="review-header">
                            <div class="review-author">
                                <div class="review-author-icon-wrapper">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div class="review-author-info">
                                    <h3 class="review-author-name">{{ $review->author_name }}</h3>
                                </div>
                            </div>
                            <div class="review-date">
                                {{ \Carbon\Carbon::parse($review->created_at)->format('d.m.Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <button class="btn btn-primary review-toggle-btn" type="button" data-bs-toggle="modal" data-bs-target="#reviewModal">
        <i class="bi bi-star-fill me-2"></i>დატოვეთ შეფასება
    </button>
</section>

<!-- პროფესიონალური რჩევები -->
<section class="blog-section">
    <div class="section-header">
        <h2 class="section-title">პროფესიონალური რჩევები</h2>
        <a href="{{ route('blog.index') }}" class="section-more blog-more">ყველა <i class="bi bi-arrow-up-right"></i></a>
    </div>
    <div class="blog-slider-container">
        <div class="blog-slider">
            @forelse(\App\Models\BlogPost::latest()->take(6)->get() as $post)
                <div class="blog-slider-item">
                    <article class="blog-card">
                        @if($post->image)
                            <div class="blog-card-img-container">
                                <img src="{{ asset('storage/' . $post->image) }}"
                                     class="blog-card-img"
                                     alt="{{ $post->title }}"
                                     loading="lazy">
                                <div class="blog-card-img-overlay"></div>
                            </div>
                        @endif
                        <div class="blog-card-body">
                            <h3 class="blog-card-title">{{ $post->title }}</h3>
                            <p class="blog-card-text">
                                {{ Str::limit($post->excerpt ?? strip_tags($post->content), 100) }}
                            </p>
                            <div class="blog-card-footer">
                                <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-custom btn-sm">
                                    სრულად ნახვა
                                </a>
                                <div class="blog-date">
                                    <i class="far fa-calendar-alt"></i>
                                    {{ $post->created_at->format('d.m.Y') }}
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-4">
                    <p>ახალი სტატიები მალე დაემატება</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ბრენდების სლაიდერი -->
<div class="brands-slider-container">
    <div class="brands-slider">
        <div class="brands-track">
            <div class="brand-slide"><img src="/images/brands/images.jpg" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/oven.png" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/ciq.png" alt="CIQ" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/ai.png" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/no.webp" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/k.png" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/aht.png" alt="AHT" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/images.jpg" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/oven.png" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/ciq.png" alt="CIQ" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/ai.png" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/no.webp" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/k.png" alt="პარტნიორი ბრენდი" class="brand-logo" loading="lazy"></div>
            <div class="brand-slide"><img src="/images/brands/aht.png" alt="AHT" class="brand-logo" loading="lazy"></div>
        </div>
    </div>
</div>
</div>{{-- .home-content-wrap --}}

{{-- შეფასების Modal --}}
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius:18px; overflow:hidden;">

            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold mb-1" id="reviewModalLabel">
                        <i class="bi bi-star-fill text-warning me-2"></i>შეფასების დატოვება
                    </h5>
                    <p class="text-muted small mb-0">თქვენი აზრი ჩვენთვის მნიშვნელოვანია</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="დახურვა"></button>
            </div>

            <div class="modal-body px-4 pb-4 pt-3">

                {{-- ფორმა --}}
                <div id="reviewFormWrap">
                    <form id="reviewAjaxForm" action="{{ route('reviews.store') }}" method="POST">
                        @csrf

                        <div class="mb-4 text-center">
                            <div class="modal-star-rating">
                                <input type="radio" id="mrating5" name="rating" value="5" checked>
                                <label for="mrating5"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" id="mrating4" name="rating" value="4">
                                <label for="mrating4"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" id="mrating3" name="rating" value="3">
                                <label for="mrating3"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" id="mrating2" name="rating" value="2">
                                <label for="mrating2"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" id="mrating1" name="rating" value="1">
                                <label for="mrating1"><i class="bi bi-star-fill"></i></label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="text" class="form-control rounded-3"
                                   name="author_name" id="r_name" placeholder="თქვენი სახელი" required>
                            <div class="invalid-feedback" id="err_name"></div>
                        </div>

                        <div class="mb-3">
                            <input type="email" class="form-control rounded-3"
                                   name="author_email" placeholder="ელ. ფოსტა (არ გამოჩნდება)">
                        </div>

                        <div class="mb-4">
                            <textarea class="form-control rounded-3" name="content" id="r_content"
                                      rows="4" placeholder="დაწერეთ თქვენი შეფასება..." required></textarea>
                            <div class="invalid-feedback" id="err_content"></div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold" id="reviewSubmitBtn">
                            <i class="bi bi-send me-2"></i>გაგზავნა
                        </button>
                    </form>
                </div>

                {{-- დადასტურება --}}
                <div id="reviewSuccess" style="display:none; text-align:center; padding: 24px 0 16px;">
                    <div style="font-size:3.5rem; margin-bottom:12px;">✅</div>
                    <h5 class="fw-bold mb-2" style="color:#1a365d;">გმადლობთ შეფასებისთვის!</h5>
                    <p class="text-muted mb-4">თქვენი შეფასება მიღებულია და განხილვის შემდეგ გამოჩნდება.</p>
                    <button type="button" class="btn btn-primary rounded-3 px-4" data-bs-dismiss="modal">
                        დახურვა
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('reviewAjaxForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('reviewSubmitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>იგზავნება...';

    // clear previous errors
    document.querySelectorAll('#reviewAjaxForm .form-control').forEach(el => el.classList.remove('is-invalid'));

    try {
        const res = await fetch(this.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('[name=_token]').value },
            body: new FormData(this)
        });
        const data = await res.json();

        if (res.ok) {
            document.getElementById('reviewFormWrap').style.display = 'none';
            document.getElementById('reviewSuccess').style.display = 'block';
        } else if (res.status === 422) {
            // validation errors
            Object.entries(data.errors || {}).forEach(([field, msgs]) => {
                const input = document.querySelector(`#reviewAjaxForm [name="${field}"]`);
                if (input) {
                    input.classList.add('is-invalid');
                    const errEl = document.getElementById('err_' + field.replace('author_', ''));
                    if (errEl) errEl.textContent = msgs[0];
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

// reset modal on close
document.getElementById('reviewModal')?.addEventListener('hidden.bs.modal', function() {
    document.getElementById('reviewFormWrap').style.display = 'block';
    document.getElementById('reviewSuccess').style.display = 'none';
    document.getElementById('reviewAjaxForm').reset();
    const btn = document.getElementById('reviewSubmitBtn');
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-send me-2"></i>გაგზავნა';
    document.querySelectorAll('#reviewAjaxForm .form-control').forEach(el => el.classList.remove('is-invalid'));
});
</script>
