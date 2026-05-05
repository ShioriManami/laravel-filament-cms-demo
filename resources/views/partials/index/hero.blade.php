@php
    $hero = $sections['hero'] ?? null;
    $item = $hero?->items?->first();
@endphp

<section class="relative bg-gradient-to-br from-sky-600 to-sky-800 text-white">
    <div class="max-w-7xl mx-auto px-6 py-24 md:py-32">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-headline font-bold mb-6 leading-tight">
                {{ $hero?->heading ?? 'Bienvenido a nuestro sitio' }}
            </h1>
            <p class="text-lg md:text-xl text-sky-100 mb-8">
                {{ $hero?->subheading ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.' }}
            </p>
            @if ($item?->content['cta_text'] ?? null)
                <a href="{{ $item->content['cta_url'] ?? '#' }}"
                   class="inline-block px-8 py-4 bg-white text-sky-700 font-semibold rounded-lg hover:bg-sky-50 transition-all">
                    {{ $item->content['cta_text'] }}
                </a>
            @endif
        </div>
    </div>
</section>
