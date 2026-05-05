<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($page) ? ($page->meta_title ?? 'Lumen Agency') : 'Lumen Agency' }}</title>
    @if(isset($page) && $page->meta_description)
    <meta name="description" content="{{ $page->meta_description }}">
    @endif
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- Prevent FOUC: apply dark class before paint --}}
    <script>
        (function() {
            const stored = localStorage.getItem('theme');
            if (stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 transition-colors duration-300">

    <!-- Preloader -->
    <div id="preloader" class="fixed inset-0 z-[100] bg-white dark:bg-slate-900 flex flex-col items-center justify-center gap-6 transition-opacity duration-500">
        <img src="{{ asset('assets/logo/logo.svg') }}" alt="Cargando..." class="h-16 w-auto animate-pulse">
        <div class="w-48 h-1 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
            <div id="preloader-bar" class="h-full bg-sky-600 rounded-full" style="width: 0%; transition: width 0.3s ease;"></div>
        </div>
    </div>

    {{-- Preview mode banner (admin only) --}}
    @if(request()->query('preview') === 'draft' && auth()->check() && auth()->user()->is_admin)
        <div style="position: fixed; top: 0; left: 0; right: 0; z-index: 9999; background: #f59e0b; color: #1e293b; text-align: center; padding: 8px 16px; font-size: 14px; font-weight: 600; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
            ⚠️ Modo Preview — Estás viendo contenido no publicado.
            <a href="{{ url()->current() }}" style="margin-left: 12px; color: #1e293b; text-decoration: underline; font-weight: 400;">Salir de preview</a>
        </div>
    @endif

    <!-- Header -->
    <header id="main-header" class="fixed top-0 left-0 right-0 z-50 bg-white/90 dark:bg-slate-900/90 backdrop-blur-lg border-b border-slate-200/50 dark:border-slate-700/50 transition-transform duration-300">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('assets/logo/logo.svg') }}" alt="Lumen Agency" class="h-14 md:h-16 w-auto">
                <span class="text-slate-700 dark:text-slate-200 font-semibold text-lg hidden sm:inline">{{ ($settings['general']['brand_name'] ?? null) ?? 'Lumen Agency' }}</span>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                @if(isset($navigation) && $navigation->count())
                    @foreach($navigation as $navItem)
                        @if($navItem->label === 'Contacto')
                            <!-- Dark mode toggle -->
                            <button id="theme-toggle" type="button" class="p-2 rounded-full text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-sky-600 dark:hover:text-sky-400 transition-colors" aria-label="Cambiar tema">
                                <!-- Sun icon (visible in dark mode) -->
                                <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <!-- Moon icon (visible in light mode) -->
                                <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                </svg>
                            </button>
                            <a href="{{ $navItem->url }}" target="{{ $navItem->target ?? '_self' }}" class="px-5 py-2.5 bg-sky-600 text-white font-semibold rounded-lg hover:bg-sky-700 transition-all hover:shadow-lg">{{ $navItem->label }}</a>
                        @else
                            <a href="{{ $navItem->url }}" target="{{ $navItem->target ?? '_self' }}" class="text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium transition-colors">{{ $navItem->label }}</a>
                        @endif
                    @endforeach
                @else
                    <a href="/" class="text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium transition-colors">Inicio</a>
                    <a href="/nosotros" class="text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium transition-colors">Nosotros</a>
                    <a href="/servicios" class="text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium transition-colors">Servicios</a>
                    <!-- Dark mode toggle -->
                    <button id="theme-toggle" type="button" class="p-2 rounded-full text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-sky-600 dark:hover:text-sky-400 transition-colors" aria-label="Cambiar tema">
                        <!-- Sun icon (visible in dark mode) -->
                        <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <!-- Moon icon (visible in light mode) -->
                        <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </button>
                    <a href="/contacto" class="px-5 py-2.5 bg-sky-600 text-white font-semibold rounded-lg hover:bg-sky-700 transition-all hover:shadow-lg">Contacto</a>
                @endif
            </nav>

            <button id="mobile-menu-btn" class="md:hidden p-2 text-slate-600 dark:text-slate-300 hover:text-sky-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700">
            <nav class="flex flex-col p-4 gap-4">
                @if(isset($navigation) && $navigation->count())
                    @foreach($navigation as $navItem)
                        @if($navItem->label === 'Contacto')
                            <!-- Dark mode toggle (mobile) -->
                            <button id="theme-toggle-mobile" type="button" class="flex items-center gap-3 text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium py-2" aria-label="Cambiar tema">
                                <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                </svg>
                                <span class="dark:hidden">Modo Oscuro</span>
                                <span class="hidden dark:inline">Modo Claro</span>
                            </button>
                            <a href="{{ $navItem->url }}" target="{{ $navItem->target ?? '_self' }}" class="px-5 py-2.5 bg-sky-600 text-white font-semibold rounded-lg text-center">{{ $navItem->label }}</a>
                        @else
                            <a href="{{ $navItem->url }}" target="{{ $navItem->target ?? '_self' }}" class="text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium py-2">{{ $navItem->label }}</a>
                        @endif
                    @endforeach
                @else
                    <a href="/" class="text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium py-2">Inicio</a>
                    <a href="/nosotros" class="text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium py-2">Nosotros</a>
                    <a href="/servicios" class="text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium py-2">Servicios</a>
                    <!-- Dark mode toggle (mobile) -->
                    <button id="theme-toggle-mobile" type="button" class="flex items-center gap-3 text-slate-600 dark:text-slate-300 hover:text-sky-600 font-medium py-2" aria-label="Cambiar tema">
                        <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <span class="dark:hidden">Modo Oscuro</span>
                        <span class="hidden dark:inline">Modo Claro</span>
                    </button>
                    <a href="/contacto" class="px-5 py-2.5 bg-sky-600 text-white font-semibold rounded-lg text-center">Contacto</a>
                @endif
            </nav>
        </div>
    </header>

    <main class="flex-grow pt-16">

    @yield('content')

    </main>

    <!-- Footer -->
    <footer class="bg-sky-600 dark:bg-slate-800 text-white mt-20">
        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <!-- Logo y Descripcion -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('assets/logo/logo.svg') }}" alt="Lumen Agency" class="h-12 w-auto brightness-0 invert">
                    </div>
                    <p class="text-sky-100 dark:text-slate-300 max-w-md leading-relaxed">
                        {{ ($settings['footer']['description'] ?? null) ?? 'Líderes en servicios de seguridad privada en todo el territorio mexicano. Protegemos lo que más valoras con profesionales altamente capacitados.' }}
                    </p>
                    {{-- Social Icons (dynamic from settings with custom icon support) --}}
                    @php
                        $socialData = \App\Models\SiteSetting::getSocialLinks();
                        $builtInIcons = [
                            'facebook' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
                            'instagram' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>',
                            'linkedin' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
                            'x' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
                            'twitter' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
                            'youtube' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
                            'tiktok' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>',
                            'whatsapp' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
                            'telegram' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>',
                            'threads' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.186 24h-.007c-3.581-.024-6.334-1.205-8.184-3.509C2.35 18.44 1.5 15.586 1.472 12.01v-.017c.03-3.579.879-6.43 2.525-8.482C5.845 1.205 8.6.024 12.18 0h.014c2.746.02 5.043.725 6.826 2.098 1.677 1.29 2.858 3.13 3.509 5.467l-2.04.569c-1.104-3.96-3.898-5.984-8.304-6.015-2.91.022-5.11.936-6.54 2.717C4.307 6.504 3.616 8.914 3.589 12c.027 3.086.718 5.496 2.057 7.164 1.43 1.783 3.631 2.698 6.54 2.717 2.623-.02 4.358-.631 5.8-2.045 1.647-1.613 1.618-3.593 1.09-4.798-.31-.71-.873-1.3-1.634-1.75-.192 1.352-.622 2.446-1.284 3.272-.886 1.102-2.14 1.704-3.73 1.79-1.202.065-2.361-.218-3.259-.801-1.063-.689-1.685-1.74-1.752-2.96-.065-1.187.408-2.264 1.33-3.03.858-.712 2.04-1.122 3.42-1.187 1.143-.053 2.19.073 3.12.367.076-.407.107-.837.091-1.283-.057-1.576-.604-2.776-1.584-3.469-.938-.663-2.193-.937-3.638-.798-1.16.11-2.14.537-2.825 1.034l-1.143-1.679C8.64 3.16 10.025 2.597 11.64 2.46c1.943-.185 3.694.178 5.07 1.049 1.447 1.016 2.27 2.643 2.345 4.733.024.656-.012 1.29-.106 1.896 1.041.659 1.86 1.524 2.355 2.573.716 1.517.85 4.114-1.197 6.156-1.834 1.828-4.04 2.634-7.14 2.655l.004-.001zm1.57-8.372c-.063-.024-.126-.046-.19-.066a8.73 8.73 0 0 0-2.508-.373c-.932.043-1.698.294-2.22.726-.488.404-.726.93-.69 1.522.043.742.413 1.333 1.07 1.713.624.36 1.392.525 2.22.477 1.083-.059 1.943-.464 2.555-1.2.488-.588.78-1.358.914-2.309a2.556 2.556 0 0 0-.007-.03l-.008-.038c-.045-.216-.11-.426-.195-.629l.059.207z"/></svg>',
                        ];
                        $defaultIcon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>';
                    @endphp
                    @if(!empty($socialData))
                        <div class="flex items-center gap-3 mt-6">
                            @foreach($socialData as $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener"
                                   class="w-10 h-10 bg-white/10 hover:bg-white/20 rounded-lg flex items-center justify-center transition-colors text-white"
                                   aria-label="{{ ucfirst($social['platform']) }}"
                                   title="{{ ucfirst($social['platform']) }}">
                                    @if(!empty($social['icon']))
                                        <img src="/assets/{{ $social['icon'] }}" alt="{{ $social['platform'] }}" class="w-5 h-5 brightness-0 invert">
                                    @else
                                        {!! $builtInIcons[$social['platform']] ?? $defaultIcon !!}
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Enlaces Rapidos -->
                <div>
                    <h4 class="font-semibold mb-4 text-lg">Enlaces</h4>
                    <ul class="space-y-3">
                        @if(isset($navigation) && $navigation->count())
                            @foreach($navigation as $navItem)
                                <li><a href="{{ $navItem->url }}" target="{{ $navItem->target ?? '_self' }}" class="text-sky-100 dark:text-slate-400 hover:text-white transition-colors">{{ $navItem->label }}</a></li>
                            @endforeach
                        @else
                            <li><a href="/" class="text-sky-100 dark:text-slate-400 hover:text-white transition-colors">Inicio</a></li>
                            <li><a href="/nosotros" class="text-sky-100 dark:text-slate-400 hover:text-white transition-colors">Nosotros</a></li>
                            <li><a href="/servicios" class="text-sky-100 dark:text-slate-400 hover:text-white transition-colors">Servicios</a></li>
                            <li><a href="/contacto" class="text-sky-100 dark:text-slate-400 hover:text-white transition-colors">Contacto</a></li>
                        @endif
                    </ul>
                </div>

                <!-- Contacto -->
                <div>
                    <h4 class="font-semibold mb-4 text-lg">Contacto</h4>
                    <ul class="space-y-3 text-sky-100 dark:text-slate-400">
                        <li class="text-sm">Nuestro equipo está listo para brindarte la mejor atención.</li>
                        <li>{{ ($settings['contact']['address'] ?? null) ?? 'Pascual Orozco 12, Col San Lorenzo La Cebada' }}</li>
                        <li>{{ ($settings['contact']['phone'] ?? null) ?? '56 1116 2710' }}</li>
                        <li>{{ ($settings['contact']['email'] ?? null) ?? 'proteccionyresguardo1@hotmail.com' }}</li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-sky-500 dark:border-slate-700 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sky-200 dark:text-slate-500 text-sm">{{ ($settings['footer']['copyright'] ?? null) ?? '© 2026  Lumen Agency. Todos los derechos reservados.' }}</p>
                <div class="flex gap-6">
                    <a href="#" class="text-sky-200 dark:text-slate-500 hover:text-white transition-colors text-sm">Términos</a>
                    <a href="#" class="text-sky-200 dark:text-slate-500 hover:text-white transition-colors text-sm">Privacidad</a>
                </div>
            </div>
        </div>
    </footer>


    <script>
        // Mobile menu toggle
        if (typeof mobileMenuBtn === 'undefined') {
            var mobileMenuBtn = document.getElementById('mobile-menu-btn');
        }
        if (typeof mobileMenu === 'undefined') {
            var mobileMenu = document.getElementById('mobile-menu');
        }
        mobileMenuBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Theme toggle
        function toggleTheme() {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }
        document.getElementById('theme-toggle')?.addEventListener('click', toggleTheme);
        document.getElementById('theme-toggle-mobile')?.addEventListener('click', toggleTheme);
    </script>

</body>
</html>
