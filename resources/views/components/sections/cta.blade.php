<section class="py-20 bg-sky-600 dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="rounded-2xl p-12 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-sky-500/20 rounded-full translate-y-1/2 -translate-x-1/2"></div>
            <div class="relative z-10">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">{{ $section->heading ?? '' }}</h2>
                @if($section->subheading)
                    <p class="text-sky-100 text-lg max-w-2xl mx-auto mb-8">{{ $section->subheading }}</p>
                @endif
                @php $ctaItem = $section->items->first(); @endphp
                <a href="{{ $ctaItem->content['url'] ?? '/contacto' }}" class="inline-block bg-white text-sky-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-sky-50 transition-all hover:shadow-xl">
                    {{ $ctaItem->content['button_text'] ?? $ctaItem->content['label'] ?? 'Contactar' }}
                </a>
            </div>
        </div>
    </div>
</section>
