@php
    $savedOptions = collect($product->variants ?? [])->keyBy('id');
    $groups = old('variants_present') ? old('variants', []) : (isset($product) ? $product->variantGroups() : []);
@endphp
<section class="variant-editor" aria-labelledby="variantsTitle">
    <input type="hidden" name="variants_present" value="1">
    <strong id="variantsTitle">ვარიაციები</strong>
    <p class="small text-muted mt-1 mb-2">აირჩიეთ ჯგუფი ან შექმენით საკუთარი. თითოეულ ვარიანტს შეგიძლიათ ცალკე ფოტო დაუმატოთ.</p>
    <div class="d-flex flex-wrap gap-2">
        @foreach(['ფერი', 'ძაბვა', 'ზომა', ''] as $preset)
            <button type="button" class="btn btn-light btn-sm" data-add-group="{{ $preset }}">
                <i class="bi bi-plus-lg"></i>{{ $preset ?: 'სხვა ჯგუფი' }}
            </button>
        @endforeach
    </div>
    <div id="variantGroups">
        @foreach(array_values($groups) as $groupIndex => $group)
            @include('admin.partials.variant-group')
        @endforeach
    </div>
    <template id="variantGroupTemplate">
        @include('admin.partials.variant-group', ['groupIndex' => '__group__', 'group' => []])
    </template>
    <template id="variantOptionTemplate">
        @include('admin.partials.variant-option', ['groupIndex' => '__group__', 'index' => '__option__', 'option' => []])
    </template>
</section>
