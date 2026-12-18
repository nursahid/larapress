@extends(theme_view('layout'))

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xs text-slate-900">
        <div class="flex items-center justify-between mb-6">
            <h1 class="font-serif text-2xl font-bold">Profil Penulis</h1>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                    <i class="fa-solid fa-right-from-bracket mr-1"></i>Keluar
                </button>
            </form>
        </div>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="fullname" value="{{ old('fullname', $user->fullname) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pekerjaan / Jabatan</label>
                    <input type="text" name="job" value="{{ old('job', $user->job) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Bio Singkat</label>
                <textarea name="bio" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('bio', $user->bio) }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Website</label>
                    <input type="url" name="website" value="{{ old('website', $user->website) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Instagram URL</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $user->instagram_url) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-600 transition">Simpan Profil</button>
        </form>
    </div>
</div>
@endsection
