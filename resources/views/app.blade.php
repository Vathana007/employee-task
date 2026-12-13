<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="{{ config('app.env') === 'production' ? 'index,follow' : 'noindex,nofollow' }}">
        <meta name="description" content="{{ config('seo.site_description') }}">
        <meta name="keywords" content="employee task management, project tracking, team dashboard, productivity system">
        <meta name="author" content="{{ config('seo.site_name') }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ config('seo.site_name') }}">
        <meta property="og:description" content="{{ config('seo.site_description') }}">
        <meta property="og:url" content="{{ config('app.url') }}">
        <meta property="og:site_name" content="{{ config('seo.site_name') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ config('seo.site_name') }}">
        <meta name="twitter:description" content="{{ config('seo.site_description') }}">
        <link rel="canonical" href="{{ config('app.url') }}">
        @if (config('seo.google_site_verification'))
            <meta name="google-site-verification" content="{{ config('seo.google_site_verification') }}">
        @endif
        <title>{{ config('seo.site_name') }}</title>
        @vite(['resources/css/app.css', 'resources/ts/app.ts'])
    </head>
    <body class="antialiased">
        <div id="app"></div>
    </body>
</html>
