@php
    $prefix = "variants[{$groupIndex}][options][{$index}]";
    $photo = $savedOptions->get($option['id'] ?? '')['image'] ?? null;
@endphp
<div class="variant-option">
    @isset($option['id'])
        <input type="hidden" name="{{ $prefix }}[id]" value="{{ $option['id'] }}">
    @endisset
    <input type="color" name="{{ $prefix }}[hex]" value="{{ $option['hex'] ?? '#1a365d' }}" aria-label="ფერის არჩევა">
    <input type="text" class="form-control" name="{{ $prefix }}[name]" value="{{ $option['name'] ?? '' }}"
           aria-label="ვარიანტის სახელი" placeholder="ვარიანტის სახელი" required maxlength="80">
    <div class="variant-photo">
        <img alt="" @if($photo) src="{{ asset('storage/'.$photo) }}" @else hidden @endif>
        <label class="btn btn-light btn-sm">
            <i class="bi bi-camera"></i>ფოტო
            <input class="visually-hidden" name="{{ $prefix }}[photo]" type="file" accept="image/jpeg,image/png,image/gif,image/webp">
        </label>
        <input type="hidden" name="{{ $prefix }}[remove_photo]" value="{{ (int) !empty($option['remove_photo']) }}">
        <button type="button" class="btn btn-sm text-danger" data-clear-photo aria-label="ფოტოს მოხსნა" title="ფოტოს მოხსნა" @if(!$photo) hidden @endif>
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <button class="btn btn-sm text-danger" type="button" data-remove-option aria-label="ვარიანტის წაშლა" title="ვარიანტის წაშლა"><i class="bi bi-trash3"></i></button>
</div>
