@php
    $section = $sections['cta'] ?? null;
@endphp

<section class="py-20 bg-sky-600 dark:bg-sky-800">
    <div class="max-w-4xl mx-auto px-6 text-center text-white">
        <h2 class="text-3xl md:text-4xl font-headline font-bold mb-4">
            {{ $section?->heading ?? '¿Listo para empezar?' }}
        </h2>
        <p class="text-sky-100 mb-8 text-lg">
            {{ $section?->subheading ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.' }}
        </p>
        <a href="/contacto" class="inline-block px-8 py-4 bg-white text-sky-700 font-semibold rounded-lg hover:bg-sky-50 transition-all">
            Contactanos
        </a>
    </div>
</section>
