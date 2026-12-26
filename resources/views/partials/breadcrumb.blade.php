<nav aria-label="გვერდის გზა" class="icetech-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('home') }}" aria-label="მთავარი"><i class="bi bi-house-door" aria-hidden="true"></i><span> მთავარი</span></a>
        </li>
        @foreach($crumbs as $crumb)
            @if($loop->last)
                <li class="breadcrumb-item active" aria-current="page"><span>{{ $crumb['label'] }}</span></li>
            @else
                <li class="breadcrumb-item">
                    <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                </li>
            @endif
        @endforeach
    </ol>
</nav>
