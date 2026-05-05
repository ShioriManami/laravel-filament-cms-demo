<section class="py-20 bg-white dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-6">
        @if($section->heading)
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-sky-600 mb-4">{{ $section->heading }}</h2>
            </div>
        @endif
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($section->items as $item)
                <div class="bg-slate-50 dark:bg-slate-900 rounded-2xl p-8">
                    @if($item->content['title'] ?? null)
                        <h3 class="text-xl font-bold text-sky-600 mb-3">{{ $item->content['title'] }}</h3>
                    @endif
                    @if($item->content['text'] ?? null)
                        <p class="text-slate-600 dark:text-slate-300 leading-relaxed">{!! nl2br(e($item->content['text'])) !!}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
