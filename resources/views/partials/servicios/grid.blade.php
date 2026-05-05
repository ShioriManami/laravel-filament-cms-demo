@php
    $section = $sections['grid'] ?? null;
    $items = $section?->items ?? collect();
@endphp

<section class="py-20 bg-white dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-headline font-bold text-center text-slate-800 dark:text-white mb-12">
            {{ $section?->heading ?? 'Lo que ofrecemos' }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($items as $item)
                <article class="bg-slate-50 dark:bg-slate-800 rounded-xl p-6 shadow hover:shadow-lg transition-all">
                    <h3 class="font-bold text-xl text-slate-800 dark:text-white mb-2">
                        {{ $item->content['title'] ?? '' }}
                    </h3>
                    <p class="text-slate-600 dark:text-slate-300">{{ $item->content['subtitle'] ?? '' }}</p>
                </article>
            @empty
                <p class="col-span-full text-center text-slate-500">Configura los servicios desde el panel admin.</p>
            @endforelse
        </div>
    </div>
</section>