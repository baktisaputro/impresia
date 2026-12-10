@php $s = $sections->get('content'); @endphp
<x-layouts.site :title="$page->meta_title ?: $page->title" :description="$page->meta_description">
    <x-page-hero :section="null" :fallback-title="$s?->title ?: $page->title" :compact="true" />
    <main class="container-site py-14 sm:py-20">
        <div class="prose-impresia max-w-3xl text-lg">{!! $s?->body !!}</div>
        <p class="mt-10 max-w-3xl text-muted">{{ __('Kontak pengelola data') }}: {{ setting('site.legal_name') }}@if ($e = setting('contact.email')), <a href="mailto:{{ $e }}" class="text-brand-blue underline underline-offset-2">{{ $e }}</a>@endif.</p>
    </main>
</x-layouts.site>
