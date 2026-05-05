<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('admin.preview.widget_title') }}
        </x-slot>
        <x-slot name="description">
            {{ __('admin.preview.widget_desc') }}
        </x-slot>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 0.75rem;">
            @foreach(\App\Models\Page::orderBy('title')->get() as $page)
                @php
                    $slugMap = ['home' => '/', 'nosotros' => '/nosotros', 'servicios' => '/servicios', 'contacto' => '/contacto'];
                    $url = ($slugMap[$page->slug] ?? "/{$page->slug}") . '?preview=draft';
                @endphp
                <a href="{{ url($url) }}" target="_blank" rel="noopener"
                   style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid; text-decoration: none; transition: all 0.15s;
                   {{ $page->status === 'published' ? 'border-color: #e5e7eb; color: #374151;' : 'border-color: #fbbf24; color: #92400e; background: #fffbeb;' }}"
                   onmouseover="this.style.borderColor='#0284c7'; this.style.background='#f0f9ff';"
                   onmouseout="this.style.borderColor='{{ $page->status === 'published' ? '#e5e7eb' : '#fbbf24' }}'; this.style.background='{{ $page->status === 'published' ? 'transparent' : '#fffbeb' }}';">
                    <svg style="width:20px; height:20px; color: #0284c7; flex-shrink:0;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <div>
                        <div style="font-weight: 600; font-size: 0.875rem;">{{ $page->title }}</div>
                        <div style="font-size: 0.75rem; opacity: 0.6;">
                            {{ $page->status === 'published' ? __('admin.common.published') : __('admin.common.draft') }}
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
