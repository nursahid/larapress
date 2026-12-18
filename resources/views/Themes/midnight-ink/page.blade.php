@extends('Themes.midnight-ink.layout')

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-12">
    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-8 sm:p-12">
        <h1 class="text-3xl font-bold text-white mb-6">{{ $page->title }}</h1>
        <div class="prose prose-invert prose-emerald max-w-none">{!! $page->content !!}</div>
    </div>
</div>
@endsection
