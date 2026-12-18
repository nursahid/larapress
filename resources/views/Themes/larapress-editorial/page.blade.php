@extends('Themes.larapress-editorial.layout')

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-12">
    <div class="rounded-2xl border border-slate-200/80 bg-white p-8 sm:p-12 shadow-xs">
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 mb-6">{{ $page->title }}</h1>
        <div class="prose prose-slate prose-lg max-w-none">
            {!! $page->content !!}
        </div>
    </div>
</div>
@endsection
