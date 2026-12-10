@php /** @var \App\Models\Media $media */ @endphp
<div style="border-radius:.75rem;overflow:hidden;background:#0f172a">
    @if ($media->isVideo())
        <video src="{{ $media->url() }}" controls preload="metadata" @if ($media->poster) poster="{{ $media->poster->previewUrl(800) }}" @endif style="width:100%;display:block"></video>
    @elseif ($media->isEmbed())
        <div style="aspect-ratio:16/9"><iframe src="{{ $media->embed_url }}" title="{{ $media->title ?: 'Video' }}" style="width:100%;height:100%;border:0" allowfullscreen loading="lazy"></iframe></div>
    @elseif ($media->previewUrl(800))
        <img src="{{ $media->previewUrl(800) }}" alt="{{ $media->alt }}" style="width:100%;display:block">
    @endif
</div>
@if ($media->url())
    <p style="margin-top:.5rem;font-size:.85rem"><a href="{{ $media->url() }}" target="_blank" rel="noopener" style="text-decoration:underline">Buka berkas asli</a></p>
@endif
