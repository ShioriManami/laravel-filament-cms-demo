<section class="py-20 bg-white dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-6">
        @if($section->heading)
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-sky-600 mb-4">{{ $section->heading }}</h2>
                @if($section->subheading)
                    <p class="text-xl text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">{{ $section->subheading }}</p>
                @endif
            </div>
        @endif
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($section->items as $item)
                <div class="bg-slate-50 dark:bg-slate-900 rounded-2xl p-8 hover:shadow-xl transition-shadow border border-slate-100 dark:border-slate-700">
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-3">{{ $item->content['title'] ?? '' }}</h3>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">{{ $item->content['description'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
