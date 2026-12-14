<meta charset="UTF-8">
<meta name="description" content="{{ $systemSettings['meta_description'] }}">
<meta name="keywords" content="{{ $systemSettings['keywords'] }}">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', $systemSettings['website_title'])</title>
<link rel="icon" href="{{ $systemBranding['favicon_url'] }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/style.css') }}">
@stack('styles')
