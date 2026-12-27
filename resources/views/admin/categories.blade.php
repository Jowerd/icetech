@extends('admin.layout')
@section('title', 'კატეგორიები • ICETECH')
@section('content')
<div class="admin-heading">
    <h1>კატეგორიები</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i>ახალი კატეგორია</a>
</div>
@if(session('success') || session('status'))
    <div class="alert alert-success" role="status">{{ session('success') ?: session('status') }}</div>
@endif
<div class="record-filter">
    <label>
        <i class="bi bi-search"></i>
        <input id="recordSearch" class="form-control" type="search" placeholder="კატეგორიის ძიება" aria-label="კატეგორიის ძიება">
    </label>
    <span class="text-muted" role="status"><span id="recordCount">{{ $categories->count() }}</span> ჩანაწერი</span>
</div>
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 record-table">
            <thead class="bg-light border-bottom">
                <tr>
                    <th class="ps-4 py-3 text-muted small fw-bold text-uppercase" style="width: 80px;">ფოტო</th>
                    <th class="py-3 text-muted small fw-bold text-uppercase">დასახელება</th>
                    <th class="py-3 text-muted small fw-bold text-uppercase d-none d-md-table-cell">საკვანძო სიტყვები</th>
                    <th class="py-3 text-end pe-4 text-muted small fw-bold text-uppercase">მართვა</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr class="border-bottom" data-record="{{ $category->name }} {{ $category->keywords }}">
                        <td class="ps-4 py-2">
                            <div class="category-img-preview border shadow-sm">
                                @if($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="">
                                @else
                                    <i class="bi bi-folder text-muted opacity-50"></i>
                                @endif
                            </div>
                        </td>
                        <td class="py-2">
                            <span class="fw-bold text-dark d-block">{{ $category->name }}</span>
                            <span class="text-muted x-small">ID: #{{ $category->id }}</span>
                        </td>
                        <td class="py-2 d-none d-md-table-cell">
                            <code class="small text-primary bg-light px-2 py-1 rounded">{{ $category->keywords ?: '---' }}</code>
                        </td>
                        <td class="text-end pe-4 py-2">
                            <div class="btn-group shadow-sm border rounded">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-white btn-sm px-3" title="რედაქტირება">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline border-start">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="წაშლა" class="btn btn-white btn-sm px-3" onclick="return confirm('წავშალოთ?')">
                                        <i class="bi bi-trash3 text-danger"></i>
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
<p id="noRecords" class="text-center py-4 text-muted" @if($categories->isNotEmpty()) hidden @endif>ჩანაწერი ვერ მოიძებნა.</p>

@endsection
@section('scripts')
<script src="{{ asset('js/admin-records.js?v=' . filemtime(public_path('js/admin-records.js'))) }}"></script>
@endsection
