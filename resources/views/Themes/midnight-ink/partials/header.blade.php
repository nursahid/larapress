<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $meta['title'] ?? config_db('site_name', 'LaraPress') }}</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<meta name="description" content="{{ $meta['description'] ?? config_db('site_description', '') }}">
{!! render_action('head_meta', $blog ?? null, $meta ?? []) !!}
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    window.__LP_FLASH__ = {
        success: @json(session('success')),
        error: @json(session('error')),
        warning: @json(session('warning'))
    };
</script>
