@php
    [$label, $icon] = match ($condition) {
        'new' => ['ახალი', 'bi-gem'],
        'like_new' => ['ახალივით', 'bi-stars'],
        'used' => ['მეორადი', 'bi-arrow-repeat'],
        default => [null, null],
    };
@endphp
@if($label)
    <span class="condition-badge" data-condition="{{ $condition }}">
        <i class="bi {{ $icon }}" aria-hidden="true"></i>
        <span class="visually-hidden">მდგომარეობა</span>
        {{ $label }}
    </span>
@endif
