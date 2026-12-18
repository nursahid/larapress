<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include(theme_part('header'))
</head>
<body class="bg-[#FAFAFA] text-slate-900 antialiased selection:bg-blue-600 selection:text-white min-h-screen flex flex-col">
    @include(theme_part('navbar'))
    {!! render_action('after_navbar') !!}

    <main class="flex-1">
        @yield('content')
    </main>

    @include(theme_part('footer'))
    {!! render_action('footer_scripts') !!}
</body>
</html>
