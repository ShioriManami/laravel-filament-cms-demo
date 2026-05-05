<section class="py-16 bg-white dark:bg-slate-900">
    <div class="max-w-4xl mx-auto px-6">
        @if($section->heading)
            <h2 class="text-3xl font-bold text-slate-800 dark:text-white mb-4">{{ $section->heading }}</h2>
        @endif
        @if($section->subheading)
            <p class="text-slate-600 dark:text-slate-300 mb-8 text-lg leading-relaxed">{!! nl2br(e($section->subheading)) !!}</p>
        @endif
        @if($section->items->isNotEmpty())
            <div class="space-y-6">
                @foreach($section->items as $item)
                    @php $content = $item->content ?? []; @endphp
                    <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-6">
                        @if($content['title'] ?? null)
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-2">{{ $content['title'] }}</h3>
                        @elseif($content['name'] ?? null)
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-2">{{ $content['name'] }}</h3>
                        @endif
                        @if($content['text'] ?? null)
                            <p class="text-slate-600 dark:text-slate-300 leading-relaxed">{!! nl2br(e($content['text'])) !!}</p>
                        @endif
                        @if($content['description'] ?? null)
                            <p class="text-slate-600 dark:text-slate-300 leading-relaxed">{!! nl2br(e($content['description'])) !!}</p>
                        @endif
                        @if($content['value'] ?? null)
                            <p class="text-2xl font-bold text-sky-600">{{ $content['value'] }} <span class="text-sm text-slate-500">{{ $content['label'] ?? '' }}</span></p>
                        @endif
                        @if($content['button_text'] ?? null)
                            <a href="{{ $content['url'] ?? '/contacto' }}" class="inline-block mt-4 px-5 py-2.5 bg-sky-600 text-white font-semibold rounded-lg hover:bg-sky-700 transition-colors text-sm">{{ $content['button_text'] }}</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
