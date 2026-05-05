@php
    $section = $sections['cta'] ?? null;
@endphp

<section class="py-16 bg-slate-100 dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-2xl md:text-3xl font-headline font-bold text-slate-800 dark:text-white mb-4">
            {{ $section?->heading ?? '¿Tenés un proyecto en mente?' }}
        </h2>
        @if ($section?->subheading)
            <p class="text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">{{ $section->subheading }}</p>
        @else
            <p class="text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        @endif
    </div>
</section>