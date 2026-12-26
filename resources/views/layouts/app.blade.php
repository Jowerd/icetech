<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="color-scheme" content="light">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <!-- მთავარი SEO მეტა ტეგები -->
    <title>@yield('title', 'ICETECH - კომერციული სამზარეულოს და გასაცივებელი მოწყობილობები საქართველოში')</title>
    <meta name="description" content="@yield('meta_description', 'ICETECH - პროფესიონალური სამზარეულოს აღჭურვილობა, მაცივრები და კომერციული ტექნიკა ბიზნესებისთვის. საუკეთესო ხარისხის პროდუქცია საქართველოში.')">
    <meta name="keywords" content="@yield('meta_keywords', 'კომერციული სამზარეულო, სამზარეულოს აღჭურვილობა, მაცივრები, გასაცივებელი მოწყობილობები, სამზარეულოს ტექნიკა, კაფეს აღჭურვილობა, რესტორნის აღჭურვილობა, საკონდიტრო მოწყობილობები, საქართველო')">
    
    <!-- Open Graph მეტა ტეგები სოციალური მედიისთვის -->
    <meta property="og:title" content="@yield('og_title', 'ICETECH - კომერციული სამზარეულოს და გასაცივებელი მოწყობილობები')">
    <meta property="og:description" content="@yield('og_description', 'პროფესიონალური სამზარეულოს აღჭურვილობა, მაცივრები და კომერციული ტექნიკა ბიზნესებისთვის. საუკეთესო ხარისხის პროდუქცია საქართველოში.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/icetech-og-image.jpg'))">
    <meta property="og:site_name" content="ICETECH">
    <meta property="og:locale" content="ka_GE">
    
    <!-- Twitter Card მეტა ტეგები -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'ICETECH - კომერციული სამზარეულოს და გასაცივებელი მოწყობილობები')">
    <meta name="twitter:description" content="@yield('twitter_description', 'პროფესიონალური სამზარეულოს აღჭურვილობა, მაცივრები და კომერციული ტექნიკა ბიზნესებისთვის. საუკეთესო ხარისხის პროდუქცია საქართველოში.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/icetech-twitter-image.jpg'))">
    
    <!-- დამატებითი მეტა ტეგები -->
    @stack('meta')
    
    <!-- კანონიკური ლინკი -->
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- სტრუქტურირებული მონაცემები LocalBusiness-თვის (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "ICETECH",
        "description": "ყველაფერი შენი კომერციული საქმიანობისთვის",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/icetech-logo-transparent.png') }}",
        "image": "{{ asset('images/icetech-og-image.jpg') }}",
        "telephone": "+995 511 55 58 88",
        "email": "info@icetech.ge",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "ხაშური",
            "addressRegion": "შიდა ქართლი",
            "addressCountry": "GE"
        },
        "openingHours": "Mo-Fr 09:00-18:00",
        "priceRange": "₾₾₾"
    }
    </script>
    
    <!-- ლინკები -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="/images/icetech-96.png" sizes="96x96" />
    <link rel="apple-touch-icon" sizes="180x180" href="/images/icetech-180.png" />
    <link rel="manifest" href="/site.webmanifest" />
    <link rel="preload" href="/fonts/noto-georgian.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/chat.css?v='    . filemtime(public_path('css/chat.css'))) }}">
    <link rel="stylesheet" href="{{ asset('css/compare.css?v=' . filemtime(public_path('css/compare.css'))) }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/storefront.css?v=' . filemtime(public_path('css/storefront.css'))) }}">
<!-- Google tag (gtag.js) with Consent Mode -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-0VJEBWMJL1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  // Default consent state - denied until user accepts
  gtag('consent', 'default', {
    'analytics_storage': 'denied',
    'ad_storage': 'denied'
  });

  // Initialize Google Analytics with anonymized data
  gtag('config', 'G-0VJEBWMJL1', {
    'anonymize_ip': true,
    'cookie_flags': 'secure;samesite=lax',
    'allow_google_signals': false
  });
</script>
</head>
<body>
    
    <div class="utility">
        <div class="container">
            <a href="{{ route('contact') }}"><i class="bi bi-geo-alt"></i> ხაშური, ბორჯომის ქუჩა №2</a>
            <span><i class="bi bi-clock"></i> ორშ – შაბ &nbsp; 10:00 – 18:00</span>
            <nav aria-label="ინფორმაცია">
                <a href="{{ route('about') }}">ჩვენს შესახებ</a>
                <a href="{{ route('blog.index') }}">ბლოგი</a>
                <a href="{{ route('contact') }}">კონტაქტი</a>
            </nav>
        </div>
    </div>
    <header class="header">
        <div class="container header-row">
            <a class="navbar-brand" href="{{ route('home') }}" aria-label="ICETECH მთავარი გვერდი">@include('partials.identity')</a>
            <div class="catalog-menu">
                <button type="button" class="catalog-trigger" aria-expanded="false" aria-controls="catalogPanel"><i class="bi bi-grid"></i>კატალოგი<i class="bi bi-chevron-down"></i></button>
                <nav id="catalogPanel" class="catalog-panel" inert aria-label="კატეგორიები">
                    <a href="{{ route('products') }}">ყველა პროდუქტი <i class="bi bi-arrow-right"></i></a>
                    @foreach($storeCategories as $item)
                        <a href="{{ route('category.products', $item->slug) }}">
                            @if($item->image)<img src="{{ asset('storage/' . $item->image) }}" alt="" loading="lazy">@endif
                            {{ $item->name }}
                        </a>
                    @endforeach
                </nav>
            </div>
            <!-- ძიება -->
            <form action="{{ route('products.search') }}" method="GET" class="search-form" role="search" aria-label="პროდუქტის ძიება">
                <div class="search-wrapper">

                    <input class="form-control searchInput" type="search" name="query" placeholder="პროდუქტის ძიება..." aria-label="პროდუქტის ძიება" required autocomplete="off">
                    <button class="search-button" type="submit" aria-label="მოძებნე">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </button>
                    <div class="search-suggestions" id="searchSuggestions"></div>
                </div>
            </form>


            <a class="compare-shortcut" href="{{ route('products.compare') }}" aria-label="შედარება">
                <i class="bi bi-arrow-left-right"></i><span>შედარება</span>
            </a>
            <a class="call-shortcut" href="tel:+995511555888" aria-label="დარეკვა +995 511 555 888">
                <i class="bi bi-telephone"></i><span><small>დაგვირეკეთ</small>511 555 888</span>
            </a>
            <button class="navbar-toggler" type="button" aria-label="მენიუ" aria-expanded="false" aria-controls="mobileMenu">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </header>

    <!-- მობილური მენიუ -->
    <div class="mobile-menu" id="mobileMenu">
        <ul class="list-unstyled m-0">
            <li><a class="nav-link" href="{{ route('blog.index') }}"><i class="bi bi-journal-text me-2"></i>ბლოგი</a></li>
            <li>
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                    <i class="bi bi-house-door me-2" aria-hidden="true"></i>მთავარი
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('products*') ? 'active' : '' }}" href="{{ route('products') }}">
                    <i class="bi bi-box me-2" aria-hidden="true"></i>პროდუქცია
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                    <i class="bi bi-file-person me-2" aria-hidden="true"></i>ჩვენს შესახებ
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                    <i class="bi bi-envelope me-2" aria-hidden="true"></i>კონტაქტი
                </a>
            </li>
        </ul>
    </div>

    <!-- კონტენტის ნაწილი -->
<main class="content-wrapper @hasSection('full_width') full-width-page @endif">
    @hasSection('full_width')
        @yield('content')
    @else
        <div class="container">
            @yield('content')
        </div>
    @endif
</main>

    
<!-- ფუთერი -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <a href="{{ route('home') }}" class="footer-brand">@include('partials.identity')</a>
                <p>კომერციული ტექნიკა და ინვენტარი სამზარეულოსა და სავაჭრო სივრცისთვის.</p>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3">სწრაფი ბმულები</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}"><i class="bi bi-chevron-right" aria-hidden="true"></i> მთავარი</a></li>
                    <li><a href="{{ route('products') }}"><i class="bi bi-chevron-right" aria-hidden="true"></i> პროდუქცია</a></li>
                    <li><a href="{{ route('about') }}"><i class="bi bi-chevron-right" aria-hidden="true"></i> ჩვენს შესახებ</a></li>
                    <li><a href="{{ route('contact') }}"><i class="bi bi-chevron-right" aria-hidden="true"></i> კონტაქტი</a></li>
                    <li><a href="{{ route('blog.index') }}"><i class="bi bi-chevron-right" aria-hidden="true"></i> ბლოგი</a></li>
                    <li><a href="{{ route('return-policy') }}"><i class="bi bi-chevron-right" aria-hidden="true"></i> დაბრუნების პოლიტიკა</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3">საკონტაქტო ინფორმაცია</h5>
                <div class="footer-contact">
                    <p><i class="bi bi-envelope-fill" aria-hidden="true"></i> <a href="mailto:info@icetech.ge">info@icetech.ge</a></p>
                    <p><i class="bi bi-telephone-fill" aria-hidden="true"></i> <a href="tel:+995511555888">+995 511 555 888</a></p>
                    <p><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>ხაშური, ბორჯომის ქუჩა №2</p>
                    <a href="https://www.facebook.com/profile.php?id=61578383425424" class="text-white me-3" aria-label="Facebook"><i class="bi bi-facebook fs-5" aria-hidden="true"></i></a>

                </div>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-3 border-top border-light">
            <p class="mb-0">&copy; {{ date('Y') }} ICETECH. ყველა უფლება დაცულია.</p>
            <p class="mb-0">Designed & Developed by 
                <a href="https://instagram.com/kapamagaria" target="_blank" rel="noopener noreferrer" class="designer-link">@kapamagaria</a>
            </p>
        </div>
    </div>
</footer>

<!-- სკრიპტები -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/layout.js?v='  . filemtime(public_path('js/layout.js'))) }}" defer></script>
<script src="{{ asset('js/cookies.js?v=' . filemtime(public_path('js/cookies.js'))) }}" defer></script>
<script src="{{ asset('js/compare.js?v=' . filemtime(public_path('js/compare.js'))) }}" defer></script>
@stack('scripts')
<!-- ქუქის მაფრთხილებელი ბანერი -->
<div class="cookie-banner" id="cookieBanner">
    <div class="cookie-content">
        <div class="cookie-text">
            <p>ქუქებს ვიყენებთ საიტის მუშაობის გასაანალიზებლად და გასაუმჯობესებლად.</p>
        </div>
        <div class="cookie-actions">
            <button class="cookie-btn cookie-btn-accept" onclick="acceptCookies()">
                <i class="bi bi-check-lg"></i> თანხმობა
            </button>
            <button class="cookie-btn cookie-btn-decline" onclick="declineCookies()">
                <i class="bi bi-x-lg"></i> უარყოფა
            </button>
            <button class="cookie-btn cookie-btn-settings" onclick="openCookieSettings()">
                <i class="bi bi-gear"></i> პარამეტრები
            </button>
        </div>
    </div>
</div>

<!-- ქუქის პარამეტრების მოდალი -->
<div class="cookie-modal" id="cookieModal">
    <div class="cookie-modal-content">
        <div class="cookie-modal-header">
            <h4 class="cookie-modal-title">ქუქების პარამეტრები</h4>
            <button class="cookie-modal-close" onclick="closeCookieSettings()">
                <i class="bi bi-x"></i>
            </button>
        </div>
        
        <div class="cookie-category">
            <div class="cookie-category-header">
                <h5 class="cookie-category-title">აუცილებელი ქუქები</h5>
                <div class="cookie-toggle">
                    <input type="checkbox" id="essential" checked disabled>
                    <span class="cookie-slider"></span>
                </div>
            </div>
            <p class="cookie-category-desc">ეს ქუქები აუცილებელია საიტის სწორი მუშაობისთვის და არ შეიძლება გათიშვა.</p>
        </div>
        
        <div class="cookie-category">
            <div class="cookie-category-header">
                <h5 class="cookie-category-title">ანალიტიკური ქუქები</h5>
                <div class="cookie-toggle">
                    <input type="checkbox" id="analytics" checked>
                    <span class="cookie-slider"></span>
                </div>
            </div>
            <p class="cookie-category-desc">ეს ქუქები გვეხმარება საიტის გამოყენების სტატისტიკის შეგროვებაში (Google Analytics).</p>
        </div>
        
        <div class="cookie-modal-actions">
            <button class="cookie-btn cookie-btn-decline" onclick="declineCookies()">
                უარყოფა
            </button>
            <button class="cookie-btn cookie-btn-accept" onclick="saveSettings()">
                შენახვა
            </button>
        </div>
    </div>
</div>

{{-- შედარების tray --}}
<div class="compare-tray" id="compareTray">
    <div class="ctr-items" id="compareTrayItems"></div>
    <div class="compare-tray-actions">
        <a href="/compare" id="compareTrayLink" class="btn-compare-go">
            <i class="bi bi-arrow-left-right me-1"></i>შედარება (<span id="compareCount">0</span>)
        </a>
        <button class="btn-compare-clear" onclick="compareClear()">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
</div>

@include('partials.chat')
</body>
</html>
