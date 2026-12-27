@extends('admin.layout')
@section('title', 'ახალი პროდუქტი • ICETECH')
@section('content')
<div class="admin-heading">
    <h1>ახალი პროდუქტი</h1>
    <a class="btn btn-light" href="{{ route('admin.products.index') }}"><i class="bi bi-arrow-left"></i>პროდუქტები</a>
</div>
<form class="card" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    <div class="card-body p-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label for="category_id" class="form-label small fw-bold">კატეგორია</label>
                <select id="category_id" name="category_id" class="form-select border-2 shadow-none" required>
                    <option value="">-- აირჩიე --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="sub_type" class="form-label small fw-bold">ქვეკატეგორია / ტიპი</label>
                <input id="sub_type" type="text" name="sub_type" class="form-control border-2 shadow-none" placeholder="მაგ: საყინულე" value="{{ old('sub_type') }}">
            </div>
            <div class="col-md-4">
                <label for="name" class="form-label small fw-bold">დასახელება</label>
                <input id="name" type="text" name="name" class="form-control border-2 shadow-none" required value="{{ old('name') }}">
            </div>

            <div class="col-md-4">
                <label for="price" class="form-label small fw-bold">ფასი (₾)</label>
                <input id="price" type="number" step="0.01" min="0" name="price" class="form-control border-2 shadow-none" required value="{{ old('price') }}">
            </div>
            <div class="col-md-4">
                <label for="supplier_country" class="form-label small fw-bold">ქვეყანა</label>
                <select id="supplier_country" name="supplier_country" class="form-select border-2 shadow-none">
                    <option value="DE" @selected(old('supplier_country') === 'DE')>გერმანია</option>
                    <option value="IT" @selected(old('supplier_country') === 'IT')>იტალია</option>
                    <option value="TR" @selected(old('supplier_country') === 'TR')>თურქეთი</option>
                    <option value="CN" @selected(old('supplier_country') === 'CN')>ჩინეთი</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="condition" class="form-label small fw-bold">მდგომარეობა</label>
                <select id="condition" name="condition" class="form-select border-2 shadow-none">
                    <option value="new" @selected(old('condition') === 'new')>ახალი</option>
                    <option value="like_new" @selected(old('condition') === 'like_new')>ახალივით</option>
                    <option value="used" @selected(old('condition') === 'used')>მეორადი</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="image" class="form-label small fw-bold">მთავარი ფოტო</label>
                <input id="image" type="file" name="image" class="form-control border-2 shadow-none" accept="image/*">
            </div>
            <div class="col-md-4">
                <label for="galleryInputCreate" class="form-label small fw-bold">გალერეა (მრავალი ფოტო)</label>
                <input type="file" name="gallery_images[]" id="galleryInputCreate" class="form-control border-2 shadow-none" accept="image/*" multiple onchange="previewGalleryCreate(this)">
                <div id="galleryPreviewCreate" class="d-flex flex-wrap gap-1 mt-1"></div>
            </div>

            <div class="col-md-4">
                <div class="form-check form-switch mb-1">
                    <input class="form-check-input" type="checkbox" name="in_stock" id="stock" value="1" @checked(old('in_stock'))>
                    <label for="stock" class="form-check-label">მარაგშია</label>
                </div>
                @include('admin.partials.visibility')
            </div>
            @if(config('catalog.variants'))
                <div class="col-12">@include('admin.partials.variants')</div>
            @endif
            <div class="col-12 mt-3">
                <label for="description" class="form-label small fw-bold">აღწერა</label>
                <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="col-md-6 mt-3">
                <label for="video_link" class="form-label small fw-bold">ვიდეოს ბმული</label>
                <input id="video_link" type="url" name="video_link" class="form-control border-2 shadow-none" placeholder="https://..." value="{{ old('video_link') }}">
            </div>

            <div class="col-12 mt-3">
                <label for="features_text" class="form-label small fw-bold text-primary">მახასიათებლები (თითო ხაზზე თითო მახასიათებელი)</label>
                <textarea id="features_text" name="features_text" class="form-control border-2 shadow-none" rows="4" placeholder="ზომა: 200x100&#10;სიმძლავრე: 5kW">{{ old('features_text') }}</textarea>
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i>პროდუქტის დამატება</button>
            </div>
        </div>
    </div>
</form>
@endsection
@section('scripts')
@if(config('catalog.variants'))
    <script src="{{ asset('js/admin-variants.js?v=' . filemtime(public_path('js/admin-variants.js'))) }}"></script>
@endif
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.2/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#description',
        height: 250,
        menubar: false,
        plugins: 'lists link code',
        toolbar: 'undo redo | bold italic | bullist numlist | link code',
        promotion: false
    });

    function previewGalleryCreate(input) {
        const container = document.getElementById('galleryPreviewCreate');
        container.innerHTML = '';
        Array.from(input.files).forEach(file => {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.style.cssText = 'width:40px;height:40px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;';
            container.appendChild(img);
        });
    }

</script>
@endsection
