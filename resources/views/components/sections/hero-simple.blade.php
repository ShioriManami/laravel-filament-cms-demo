<section class="py-20 bg-gradient-to-br from-slate-50 via-white to-slate-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-sky-600 mb-4">{{ $section->heading }}</h1>
            @if($section->subheading)
                <p class="text-xl text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">{{ $section->subheading }}</p>
            @endif
        </div>
    </div>
</section>
