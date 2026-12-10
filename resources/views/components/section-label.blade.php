{{-- Label kecil di atas judul section: teks oranye tua + garis bidik (motif jendela bidik), tanpa pil dan tanpa titik. --}}
<p {{ $attributes->merge(['class' => 'section-label']) }}>
    <svg viewBox="0 0 14 14" class="size-3.5" aria-hidden="true"><path d="M1 5V1h4M13 9v4H9" fill="none" stroke="currentColor" stroke-width="2"/></svg>
    {{ $slot }}
</p>
