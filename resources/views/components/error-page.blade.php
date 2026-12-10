@props(['code', 'title', 'message'])
{{-- Halaman error bermerek. Tanpa query database berat; aman dipakai saat aplikasi sebagian rusak. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Impresia</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="min-h-dvh bg-white p-2 font-sans text-ink sm:p-3">
    <main class="on-dark relative flex min-h-[calc(100dvh-1rem)] flex-col justify-between overflow-hidden rounded-card bg-brand-blue-dark p-6 text-white sm:min-h-[calc(100dvh-1.5rem)] sm:p-10" style="background:#002266;color:#fff">
        <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center"><img src="{{ asset('images/brand/impresia-logo-horizontal-white.svg') }}" alt="Impresia" width="165" height="36" class="h-9 w-auto"></a>
        <div class="max-w-2xl py-16">
            <p class="font-display text-[clamp(4rem,14vw,9rem)] leading-none font-semibold text-orange-soft">{{ $code }}</p>
            <h1 class="mt-4 font-display text-[clamp(1.75rem,4vw,3rem)] leading-tight font-semibold">{{ $title }}</h1>
            <p class="mt-4 text-lg text-on-blue">{{ $message }}</p>
            <div class="mt-8 flex flex-wrap gap-3">{{ $slot }}</div>
        </div>
        <p class="text-sm text-on-blue">CV Impresia Adiyatama Mandiri</p>
    </main>
</body>
</html>
