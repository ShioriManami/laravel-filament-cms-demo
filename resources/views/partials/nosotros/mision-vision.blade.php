@php
    $section = $sections['mision-vision'] ?? null;
    $items = $section?->items ?? collect();
@endphp

<section class="py-20 bg-slate-50 dark:bg-slate-800">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-10">
        @forelse ($items as $item)
            <div>
                <h3 class="text-2xl font-headline font-bold text-slate-800 dark:text-white mb-3">
                    {{ $item->content['title'] ?? '' }}
                </h3>
                <p class="text-slate-600 dark:text-slate-300">{{ $item->content['subtitle'] ?? '' }}</p>
            </div>
        @empty
            <div>
                <h3 class="text-2xl font-headline font-bold text-slate-800 dark:text-white mb-3">Misión</h3>
                <p class="text-slate-600 dark:text-slate-300">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
            </div>
            <div>
                <h3 class="text-2xl font-headline font-bold text-slate-800 dark:text-white mb-3">Visión</h3>
                <p class="text-slate-600 dark:text-slate-300">Ut enim ad minim veniam, quis nostrud exercitation.</p>
            </div>
        @endforelse
    </div>
</section>