<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            @php($seo = $page['props']['seo'] ?? null)

            @if ($seo)
                {{-- SEO generado en PHP (App\Support\Seo): visible sin ejecutar JavaScript. --}}
                {{-- Las claves data-inertia coinciden con SeoHead.vue para que Inertia las reemplace sin duplicarlas. --}}
                <title data-inertia="">{{ $seo['title'] }}</title>
                <meta name="description" content="{{ $seo['description'] }}" data-inertia="description">
                <meta name="robots" content="{{ $seo['robots'] }}" data-inertia="robots">
                <link rel="canonical" href="{{ $seo['canonical'] }}" data-inertia="canonical">

                <meta property="og:type" content="{{ $seo['type'] }}" data-inertia="og:type">
                <meta property="og:site_name" content="{{ \App\Support\Seo::SITE_NAME }}" data-inertia="og:site_name">
                <meta property="og:locale" content="es_MX" data-inertia="og:locale">
                <meta property="og:title" content="{{ $seo['title'] }}" data-inertia="og:title">
                <meta property="og:description" content="{{ $seo['description'] }}" data-inertia="og:description">
                <meta property="og:url" content="{{ $seo['canonical'] }}" data-inertia="og:url">
                <meta property="og:image" content="{{ $seo['image'] }}" data-inertia="og:image">
                <meta property="og:image:alt" content="{{ $seo['image_alt'] }}" data-inertia="og:image:alt">

                <meta name="twitter:card" content="summary_large_image" data-inertia="twitter:card">
                <meta name="twitter:title" content="{{ $seo['title'] }}" data-inertia="twitter:title">
                <meta name="twitter:description" content="{{ $seo['description'] }}" data-inertia="twitter:description">
                <meta name="twitter:image" content="{{ $seo['image'] }}" data-inertia="twitter:image">
                <meta name="twitter:image:alt" content="{{ $seo['image_alt'] }}" data-inertia="twitter:image:alt">

                @if ($seo['schema'])
                    <script type="application/ld+json" data-inertia="schema">{!! json_encode($seo['schema'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
                @endif
            @else
                <title>{{ config('app.name', 'Laravel') }}</title>
            @endif
        </x-inertia::head>
        <link rel="manifest" href="/manifest.webmanifest">
        <meta name="theme-color" content="#243b30">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="Husky">
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
