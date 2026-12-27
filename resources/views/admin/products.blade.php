@extends('admin.layout')
@section('title', 'პროდუქტები • ICETECH')
@section('content')
<div class="admin-heading">
    <h1>პროდუქტები</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i>ახალი პროდუქტი</a>
</div>
@if(session('success') || session('status'))
    <div class="alert alert-success" role="status">{{ session('success') ?: session('status') }}</div>
@endif
<div class="record-filter">
    <label>
        <i class="bi bi-search"></i>
        <input id="recordSearch" class="form-control" type="search" placeholder="პროდუქტის ძიება" aria-label="პროდუქტის ძიება">
    </label>
    <select id="categoryFilter" class="form-select" aria-label="კატეგორიის ფილტრი">
        <option value="">ყველა კატეგორია</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
    <select id="visibilityFilter" class="form-select" aria-label="ხილვადობის ფილტრი">
        <option value="">ყველა სტატუსი</option>
        <option value="1">გამოჩენილი</option>
        <option value="0">დამალული</option>
    </select>
    <span class="text-muted" role="status"><span id="recordCount">{{ $products->count() }}</span> ჩანაწერი</span>
</div>
<div id="visibilityFeedback" class="visually-hidden" role="status"></div>
<div class="card border-0 shadow-sm rounded-1 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 record-table">
            <thead class="bg-light border-bottom text-uppercase small fw-bold text-secondary">
                <tr>
                    <th class="ps-4 py-3" style="width: 70px;">ფოტო</th>
                    <th class="py-3">პროდუქტი</th>
                    <th class="py-3 d-none d-md-table-cell">კატეგორია</th>
                    <th class="py-3">ფასი</th>
                    <th class="py-3 text-center">ხილვადობა</th>
                    <th class="py-3 text-end pe-4">მართვა</th>
                </tr>
            </thead>
            <tbody id="productList">
                @foreach ($products as $product)
                <tr class="product-item border-bottom" data-record="{{ $product->name }} {{ $product->sub_type }}" data-category="{{ $product->category_id }}" data-visible="{{ (int) $product->is_visible }}">
                    <td class="ps-4 py-2">
                        <div class="p-thumb border">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="">
                            @else
                                <i class="bi bi-box text-muted opacity-50"></i>
                            @endif
                        </div>
                    </td>
                    <td class="py-2">
                        <div class="fw-bold text-dark mb-0 product-label">{{ $product->name }}</div>
                        <div class="x-small-text text-muted">
                            @if($product->sub_type) {{ $product->sub_type }} • @endif
                            <img src="https://flagcdn.com/w20/{{ strtolower($product->supplier_country) }}.png" width="14" alt=""> {{ strtoupper($product->supplier_country) }}
                            <span class="hidden-status" @if($product->is_visible) hidden @endif>დამალულია</span>
                        </div>
                    </td>
                    <td class="py-2 d-none d-md-table-cell">
                        <span class="badge bg-light text-dark border fw-normal">{{ $product->category?->name ?? '—' }}</span>
                    </td>
                    <td class="py-2">
                        <span class="fw-bold text-nowrap">{{ number_format($product->price, 2) }}₾</span>
                        <div class="x-small-text"><i class="bi bi-eye"></i> {{ $product->views_count ?? 0 }}</div>
                    </td>
                    <td class="visibility-cell text-center">
                        <form action="{{ route('admin.products.visibility', $product) }}" method="POST" class="visibility-form">
                            @csrf @method('PATCH')
                            <input type="hidden" name="is_visible" value="{{ (int) !$product->is_visible }}">
                            <button type="submit" class="visibility-button">
                                <i class="bi {{ $product->is_visible ? 'bi-eye-slash' : 'bi-eye' }}" aria-hidden="true"></i>
                                <span>{{ $product->is_visible ? 'დამალვა' : 'გამოჩენა' }}</span>
                                <span class="visually-hidden"> — {{ $product->name }}</span>
                            </button>
                        </form>
                    </td>
                    <td class="text-end pe-4 py-2">
                        <div class="btn-group border rounded bg-white shadow-sm">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-white text-primary px-3" title="რედაქტირება">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline border-start">
                                @csrf @method('DELETE')
                                <button type="submit" title="წაშლა" class="btn btn-sm btn-white text-danger px-3" onclick="return confirm('დარწმუნებული ხართ?')">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<p id="noRecords" class="text-center py-4 text-muted" @if($products->isNotEmpty()) hidden @endif>ჩანაწერი ვერ მოიძებნა.</p>
<div class="text-end mt-4">
    <a href="{{ route('admin.resetViews') }}" onclick="return confirm('გსურთ ყველა პროდუქტის ნახვების განულება?')" class="btn btn-outline-danger btn-sm">
        <i class="bi bi-arrow-counterclockwise me-1"></i> ნახვების განულება
    </a>
</div>
@endsection
@section('scripts')
<script src="{{ asset('js/admin-records.js?v=' . filemtime(public_path('js/admin-records.js'))) }}"></script>
@endsection
