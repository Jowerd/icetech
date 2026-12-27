<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'მართვის პანელი • ICETECH')</title>
    <link rel="icon" href="{{ asset('images/icetech-96.png') }}">
    <link rel="preload" href="{{ asset('fonts/noto-georgian.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/identity.css?v=' . filemtime(public_path('css/identity.css'))) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css?v=' . filemtime(public_path('css/admin.css'))) }}">
    @yield('styles')
</head>
<body class="admin">
@hasSection('guest')
    @yield('content')
@else
    @php
        $navigation = [
            'მართვა' => [
                ['dashboard', 'grid-1x2', 'მიმოხილვა'],
                ['products.index', 'box-seam', 'პროდუქტები'],
                ['categories.index', 'collection', 'კატეგორიები'],
                ['invoices.index', 'receipt', 'ინვოისები'],
            ],
            'ვებსაიტი' => [
                ['slides.index', 'images', 'ბანერები'],
                ['blog.index', 'journal-text', 'ბლოგი'],
                ['reviews.index', 'chat-left-text', 'შეფასებები'],
            ],
        ];
    @endphp
    <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminMenu" aria-label="მართვის მენიუ">
        <div class="admin-brand">
            <a href="{{ route('admin.dashboard') }}">@include('partials.identity')</a>
            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminMenu" aria-label="მენიუს დახურვა"></button>
        </div>
        <nav aria-label="ადმინისტრაცია">
            @foreach($navigation as $group => $links)
                <div class="admin-group">{{ $group }}</div>
                @foreach($links as [$route, $icon, $label])
                    <a href="{{ route('admin.' . $route) }}" @if(request()->routeIs('admin.' . Str::before($route, '.') . '*')) aria-current="page" @endif>
                        <i class="bi bi-{{ $icon }}"></i>{{ $label }}
                    </a>
                @endforeach
            @endforeach
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"><i class="bi bi-box-arrow-left"></i>სისტემიდან გასვლა</button>
        </form>
    </aside>
    <div class="admin-space">
        <header class="admin-bar">
            <button class="btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMenu" aria-controls="adminMenu" aria-label="მენიუს გახსნა">
                <i class="bi bi-list"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="d-lg-none">@include('partials.identity')</a>
            <span class="d-none d-lg-flex"><i class="bi bi-shield-check"></i>მართვის პანელი</span>
            <a class="site-link" href="{{ route('home') }}" target="_blank" rel="noopener" aria-label="საიტის ნახვა">
                <span>საიტის ნახვა</span><i class="bi bi-arrow-up-right"></i>
            </a>
        </header>
        <main class="content">
            @if($errors->any() && !request()->routeIs('admin.slides.*'))
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $message)<div>{{ $message }}</div>@endforeach
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endif
@yield('scripts')
</body>
</html>
