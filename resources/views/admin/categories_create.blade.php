@extends('admin.layout')
@section('title', 'ახალი კატეგორია • ICETECH')
@section('content')
<div class="admin-heading">
    <h1>ახალი კატეგორია</h1>
    <a class="btn btn-light" href="{{ route('admin.categories.index') }}"><i class="bi bi-arrow-left"></i>კატეგორიები</a>
</div>
<form class="card" action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    <div class="card-body p-4">
        @csrf
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <label for="name" class="form-label small fw-bold text-dark">კატეგორიის დასახელება</label>
                <input id="name" type="text" name="name" class="form-control border-2 shadow-none py-2" placeholder="მაგ: მაცივრები" required value="{{ old('name') }}">
            </div>
            <div class="col-md-6 col-lg-4">
                <label for="keywords" class="form-label small fw-bold text-dark">საკვანძო სიტყვები (SEO)</label>
                <input id="keywords" type="text" name="keywords" class="form-control border-2 shadow-none py-2" placeholder="დახლები, თაროები, მაცივრები" value="{{ old('keywords') }}">
            </div>
            <div class="col-md-12 col-lg-4">
                <label for="image" class="form-label small fw-bold text-dark">კატეგორიის ფოტო</label>
                <input id="image" type="file" name="image" class="form-control border-2 shadow-none py-2">
            </div>
            <div class="col-12">
                <label for="description" class="form-label small fw-bold text-dark">შიდა აღწერა (სისტემისთვის)</label>
                <textarea id="description" name="description" class="form-control border-2 shadow-none" rows="2" placeholder="ჩაწერეთ მოკლე ინფორმაცია...">{{ old('description') }}</textarea>
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i>კატეგორიის დამატება</button>
            </div>
        </div>
    </div>
</form>
@endsection
