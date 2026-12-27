<div class="variant-group" data-group="{{ $groupIndex }}">
    <div class="variant-heading">
        <input class="form-control fw-bold" type="text" name="variants[{{ $groupIndex }}][name]" data-group-name
               aria-label="ჯგუფის სახელი" placeholder="ჯგუფის სახელი, მაგ. სიმძლავრე" value="{{ $group['name'] ?? '' }}" maxlength="60" required>
        <button class="btn btn-sm text-danger" type="button" data-remove-group aria-label="ჯგუფის წაშლა" title="ჯგუფის წაშლა"><i class="bi bi-trash3"></i></button>
    </div>
    <label class="small mt-2">
        <input class="form-check-input" type="checkbox" name="variants[{{ $groupIndex }}][swatches]" value="1"
               data-swatches @checked(!empty($group['swatches']))> ფერის ნიმუშების ჩვენება
    </label>
    <div class="variant-options">
        @foreach(array_values($group['options'] ?? []) as $index => $option)
            @include('admin.partials.variant-option')
        @endforeach
    </div>
    <button type="button" class="btn btn-light btn-sm mt-3" data-add-option><i class="bi bi-plus-lg"></i>ვარიანტის დამატება</button>
</div>
