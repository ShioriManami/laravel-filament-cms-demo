@php
    $section = $sections['elegirnos'] ?? null;
    $items = $section?->items ?? collect();
@endphp

<section class="py-20 bg-slate-50 dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-headline font-bold text-center text-slate-800 dark:text-white mb-12">
            {{ $section?->heading ?? '¿Por qué elegirnos?' }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse ($items as $item)
                <div class="text-center">
                    <h3 class="font-bold text-xl text-slate-800 dark:text-white mb-3">
                        {{ $item->content['title'] ?? '' }}
                    </h3>
                    <p class="text-slate-600 dark:text-slate-300">{{ $item->content['subtitle'] ?? '' }}</p>
                </div>
            @empty
                <p class="col-span-full text-center text-slate-500">Lorem ipsum dolor sit amet.</p>
            @endforelse
        </div>
    </div>
</section>
