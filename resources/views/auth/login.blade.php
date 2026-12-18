<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config_db('site_name', 'LaraPress') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>window.__LP_FLASH__ = { success: @json(session('success')), error: @json(session('error')) };</script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-white mb-3">
                <i class="fa-solid fa-feather-pointed text-lg"></i>
            </a>
            <h1 class="font-serif text-2xl font-bold text-slate-900">Masuk ke {{ config_db('site_name', 'LaraPress') }}</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola artikel, media, tema, dan plugin editorial Anda.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email atau Username</label>
                <input type="text" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                <span>Ingat sesi saya</span>
            </label>
            <button type="submit" class="w-full rounded-lg bg-slate-900 py-2.5 text-sm font-semibold text-white hover:bg-blue-600 transition">
                <i class="fa-solid fa-right-to-bracket mr-1.5"></i>Masuk
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar Kontributor</a>
        </div>
    </div>
</body>
</html>
