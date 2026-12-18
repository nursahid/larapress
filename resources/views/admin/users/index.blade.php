@extends('admin.layout')
@section('title', 'Pengguna & Penulis')

@section('content')
@if($applications->isNotEmpty())
    <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <h2 class="text-sm font-bold text-amber-900 mb-3"><i class="fa-solid fa-user-pen mr-1.5"></i>Pengajuan Kontributor Menunggu ({{ $applications->count() }})</h2>
        <div class="space-y-2">
            @foreach($applications as $app)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-white p-3.5 border border-amber-200 text-xs">
                    <div>
                        <strong class="text-slate-900">{{ $app->user?->fullname }}</strong> ({{ $app->user?->email }}) &middot; {{ $app->specialization ?: 'Umum' }}
                    </div>
                    <div class="flex gap-2">
                        <form action="{{ route('admin.applications.review', $app) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1 font-semibold text-white">Setujui (Author)</button>
                        </form>
                        <form action="{{ route('admin.applications.review', $app) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="rounded-lg bg-rose-600 px-3 py-1 font-semibold text-white">Tolak</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr><th class="px-5 py-3">Pengguna</th><th class="px-4 py-3">Artikel</th><th class="px-4 py-3">Peran &amp; Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($users as $u)
                <tr>
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $u->fullname }}</div>
                        <div class="text-xs text-slate-400">{{ $u->email }} &middot; @{{ $u->username }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-xs">{{ $u->blogs_count }}</td>
                    <td class="px-4 py-3.5">
                        <form action="{{ route('admin.users.role', $u) }}" method="POST" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <select name="role" class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs">
                                @foreach(['superadmin', 'admin', 'editor', 'author', 'subscriber'] as $r)
                                    <option value="{{ $r }}" @selected($u->role === $r)>{{ ucfirst($r) }}</option>
                                @endforeach
                            </select>
                            <label class="flex items-center gap-1 text-xs"><input type="checkbox" name="active" value="1" @checked($u->active)>Aktif</label>
                            <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-600">Simpan</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
