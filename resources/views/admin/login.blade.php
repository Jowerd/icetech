@extends('admin.layout')
@section('guest', true)
@section('title', 'ადმინისტრატორის შესვლა • ICETECH')
@section('content')
<main class="login-page">
    <div class="login-panel">
        <a href="{{ route('home') }}">@include('partials.identity')</a>
        <h1>მართვის პანელი</h1>
        @if(session('error') || $errors->any())
            <div class="alert alert-danger" role="alert">{{ session('error') ?: $errors->first() }}</div>
        @elseif(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <label for="email" class="form-label">ელფოსტა</label>
            <input type="email" id="email" name="email" class="form-control mb-3" required autocomplete="username" autofocus value="{{ old('email') }}">
            <label for="password" class="form-label">პაროლი</label>
            <div class="login-password">
                <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
                <button type="button" id="togglePassword" aria-label="პაროლის გამოჩენა" aria-pressed="false"><i class="bi bi-eye"></i></button>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-4">შესვლა <i class="bi bi-arrow-right"></i></button>
        </form>
        <a href="{{ route('home') }}" class="login-back"><i class="bi bi-arrow-left"></i> მთავარზე დაბრუნება</a>
    </div>
    <div class="login-photo" aria-hidden="true"></div>
</main>
@endsection
@section('scripts')
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const input = document.getElementById('password');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    this.setAttribute('aria-pressed', String(show));
    this.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
});
</script>
@endsection
