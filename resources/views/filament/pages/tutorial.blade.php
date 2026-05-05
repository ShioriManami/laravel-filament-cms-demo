<x-filament-panels::page>
    <style>
        .tutorial-hero {
            background: linear-gradient(135deg, #0284c7, #0ea5e9);
            border-radius: 12px;
            padding: 2rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }
        .tutorial-hero-icon {
            width: 56px;
            height: 56px;
            min-width: 56px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .tutorial-hero-icon svg {
            width: 28px;
            height: 28px;
        }
        .tutorial-hero h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }
        .tutorial-hero p {
            color: rgba(255,255,255,0.8);
            margin: 0.25rem 0 0;
            font-size: 0.95rem;
        }
        .tutorial-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 0.75rem;
            overflow: hidden;
        }
        .dark .tutorial-card {
            background: rgb(30, 30, 40);
            border-color: rgba(255,255,255,0.1);
        }
        .tutorial-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            cursor: pointer;
            user-select: none;
            transition: background 0.15s;
        }
        .tutorial-card-header:hover {
            background: #f9fafb;
        }
        .dark .tutorial-card-header:hover {
            background: rgba(255,255,255,0.03);
        }
        .tutorial-card-left {
            display: flex;
            align-items: center;
            gap: 0.875rem;
        }
        .tutorial-number {
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 8px;
            background: #e0f2fe;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
        }
        .dark .tutorial-number {
            background: rgba(2, 132, 199, 0.15);
            color: #38bdf8;
        }
        .tutorial-card-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }
        .dark .tutorial-card-title {
            color: #f3f4f6;
        }
        .tutorial-card-subtitle {
            font-size: 0.8rem;
            color: #6b7280;
            margin: 0.125rem 0 0;
        }
        .dark .tutorial-card-subtitle {
            color: #9ca3af;
        }
        .tutorial-chevron {
            width: 20px;
            height: 20px;
            min-width: 20px;
            color: #9ca3af;
            transition: transform 0.2s;
        }
        .tutorial-chevron.open {
            transform: rotate(180deg);
        }
        .tutorial-card-body {
            padding: 0 1.25rem 1.25rem;
            border-top: 1px solid #f3f4f6;
            font-size: 0.875rem;
            line-height: 1.7;
            color: #374151;
        }
        .dark .tutorial-card-body {
            border-top-color: rgba(255,255,255,0.05);
            color: #d1d5db;
        }
        .tutorial-card-body p { margin: 0.625rem 0; }
        .tutorial-card-body h4 { font-weight: 600; margin: 1rem 0 0.375rem; font-size: 0.875rem; }
        .tutorial-card-body ul, .tutorial-card-body ol { margin: 0.375rem 0; padding-left: 1.375rem; }
        .tutorial-card-body ul { list-style: disc; }
        .tutorial-card-body ol { list-style: decimal; }
        .tutorial-card-body li { margin-bottom: 0.25rem; }
        .tutorial-card-body ul ul { list-style: circle; margin-top: 0.2rem; }
        .tutorial-card-body code {
            background: rgba(0,0,0,0.06);
            padding: 0.1rem 0.35rem;
            border-radius: 4px;
            font-size: 0.8rem;
        }
        .dark .tutorial-card-body code {
            background: rgba(255,255,255,0.1);
        }
    </style>

    <div class="tutorial-hero">
        <div class="tutorial-hero-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
            </svg>
        </div>
        <div>
            <h1>{{ __('admin.tutorial.welcome_title') }}</h1>
            <p>{{ __('admin.tutorial.welcome_desc') }}</p>
        </div>
    </div>

    @php
        $tutorialSections = [
            ['key' => 'dashboard', 'number' => 1],
            ['key' => 'pages', 'number' => 2],
            ['key' => 'sections', 'number' => 3],
            ['key' => 'section_items', 'number' => 4],
            ['key' => 'site_settings', 'number' => 5],
            ['key' => 'social_media', 'number' => 6],
            ['key' => 'navigation', 'number' => 7],
            ['key' => 'contact', 'number' => 8],
            ['key' => 'preview', 'number' => 9],
            ['key' => 'language', 'number' => 10],
            ['key' => 'tips', 'number' => 11],
        ];
    @endphp

    @foreach($tutorialSections as $section)
        <div class="tutorial-card" x-data="{ open: false }">
            <div class="tutorial-card-header" @click="open = !open">
                <div class="tutorial-card-left">
                    <div class="tutorial-number">{{ $section['number'] }}</div>
                    <div>
                        <div class="tutorial-card-title">{{ __("admin.tutorial.{$section['key']}.title") }}</div>
                        <div class="tutorial-card-subtitle">{{ __("admin.tutorial.{$section['key']}.subtitle") }}</div>
                    </div>
                </div>
                <svg class="tutorial-chevron" :class="open ? 'open' : ''" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </div>
            <div x-show="open" x-cloak style="display: none;">
                <div class="tutorial-card-body">
                    {!! __("admin.tutorial.{$section['key']}.content") !!}
                </div>
            </div>
        </div>
    @endforeach
</x-filament-panels::page>
