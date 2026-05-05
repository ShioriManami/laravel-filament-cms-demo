@php
    $section = $sections['presencia'] ?? null;
@endphp

<section class="py-16 bg-slate-50 dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-2xl md:text-3xl font-headline font-bold text-slate-800 dark:text-white mb-4">
            {{ $section?->heading ?? 'Presencia nacional' }}
        </h2>
        <p class="text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
            {{ $section?->subheading ?? 'Lorem ipsum dolor sit amet.' }}
        </p>
    </div>
</section>
