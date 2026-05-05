<?php

namespace App\Http\Controllers;

use App\Services\ContentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private readonly ContentService $contentService,
    ) {}

    public function show(Request $request, string $slug = 'home'): View
    {
        $preview = $request->query('preview') === 'draft';

        if ($preview) {
            abort_unless(auth()->check() && auth()->user()->is_admin, 403);
        }

        $page = $this->contentService->getPage($slug, $preview);

        abort_unless($page, 404);

        $navigation = $this->contentService->getNavigation();

        $settings = collect(['general', 'contact', 'social', 'footer'])
            ->mapWithKeys(fn (string $group) => [$group => $this->contentService->getSettings($group)])
            ->all();

        $sections = $page->sections->keyBy('slug');

        $viewMap = [
            'home' => 'home.index',
            'nosotros' => 'home.nosotros',
            'servicios' => 'home.servicios',
            'contacto' => 'home.contacto',
        ];

        $view = $viewMap[$slug] ?? (view()->exists("home.{$slug}") ? "home.{$slug}" : 'home.generic');

        return view($view, compact('page', 'sections', 'settings', 'navigation'));
    }

    public function enviarContacto(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'mensaje' => 'required|string|max:5000',
        ]);

        return redirect()->route('contacto')
            ->with('contacto_exito', true)
            ->with('contacto_datos', ['nombre' => $validated['nombre']]);
    }
}
