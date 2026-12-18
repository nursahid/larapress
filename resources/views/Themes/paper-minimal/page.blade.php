@extends('Themes.paper-minimal.layout')

@section('content')
<div class="mx-auto max-w-3xl px-4 sm:px-6 py-14">
    <h1 class="font-serif text-3xl font-bold text-slate-900 mb-8">{{ $page->title }}</h1>
    <div class="prose prose-slate prose-lg max-w-none">{!! $page->content !!}</div>
</div>
@endsection
