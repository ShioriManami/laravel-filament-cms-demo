<section class="py-20 bg-white dark:bg-slate-900">
    <div class="max-w-4xl mx-auto px-6">
        @if($section->heading)
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-sky-600 mb-4">{{ $section->heading }}</h2>
                @if($section->subheading)
                    <p class="text-xl text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">{{ $section->subheading }}</p>
                @endif
            </div>
        @endif
    </div>
</section>
