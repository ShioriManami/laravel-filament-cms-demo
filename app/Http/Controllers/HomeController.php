<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    private function cmsDefaults(): array
    {
        return [
            'page' => null,
            'sections' => collect(),
            'settings' => ['general' => [], 'contact' => [], 'social' => [], 'footer' => []],
            'navigation' => collect(),
        ];
    }

    public function index()
    {
        return view('home.index', $this->cmsDefaults());
    }

    public function nosotros()
    {
        return view('home.nosotros', $this->cmsDefaults());
    }

    public function servicios()
    {
        return view('home.servicios', $this->cmsDefaults());
    }

    public function contacto()
    {
        return view('home.contacto', $this->cmsDefaults());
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
