@php
    $servicios = $sections['servicios'] ?? null;
    $items = $servicios?->items ?? collect();
@endphp

<section class="py-20 bg-white dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-headline font-bold text-slate-800 dark:text-white mb-4">
                {{ $servicios?->heading ?? 'Nuestros servicios' }}
            </h2>
            @if ($servicios?->subheading)
                <p class="text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">{{ $servicios->subheading }}</p>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($items as $item)
                <article class="bg-slate-50 dark:bg-slate-800 rounded-xl overflow-hidden shadow hover:shadow-lg transition-all">
                    @if ($item->content['image'] ?? null)
                        <img src="{{ $item->content['image'] }}" alt="{{ $item->content['title'] ?? '' }}" class="w-full h-40 object-cover">
                    @endif
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-slate-800 dark:text-white mb-2">
                            {{ $item->content['title'] ?? 'Servicio' }}
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 text-sm">
                            {{ $item->content['subtitle'] ?? '' }}
                        </p>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-slate-500">No hay servicios configurados aún.</p>
            @endforelse
        </div>
    </div>
</section>
