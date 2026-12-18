<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    @include(theme_part('header'))
</head>
<body class="bg-[#0B1120] text-slate-100 antialiased selection:bg-emerald-500 selection:text-slate-950 min-h-screen flex flex-col">
    @include(theme_part('navbar'))
    {!! render_action('after_navbar') !!}

    <main class="flex-1">
        @yield('content')
    </main>

    @include(theme_part('footer'))
    {!! render_action('footer_scripts') !!}
</body>
</html>
