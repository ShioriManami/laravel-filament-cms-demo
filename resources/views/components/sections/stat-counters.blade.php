<section class="py-16 bg-sky-600 dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-6">
        @if($section->heading)
            <h2 class="text-3xl font-bold text-white text-center mb-10">{{ $section->heading }}</h2>
        @endif
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($section->items as $item)
                <div class="text-center">
                    <p class="text-4xl font-bold text-white mb-2">{{ $item->content['value'] ?? '' }}</p>
                    <p class="text-sky-200 text-sm uppercase tracking-wider">{{ $item->content['label'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
