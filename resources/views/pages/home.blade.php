<x-layouts.site :title="null" :description="$page?->meta_description" :og-image="$page?->ogImage?->urlFor(1600)">
    @php $hero = $sections->get('hero'); @endphp
    @include('home.hero', ['section' => $hero, 'stats' => $sections->get('stats'), 'showreel' => $sections->get('showreel')])

    <main>
        @foreach ($sections->except(['hero', 'stats', 'showreel']) as $key => $section)
            @includeIf('home.'.$key, ['section' => $section])
        @endforeach
    </main>
</x-layouts.site>
