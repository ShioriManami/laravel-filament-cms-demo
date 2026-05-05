<?php

namespace App\Http\Controllers;

use App\Mail\ContactAutoReplyMail;
use App\Mail\ContactReceivedMail;
use App\Models\ContactSubmission;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function enviar(Request $request)
    {
        $key = 'contact-form:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 1)) {
            return redirect()->route('contacto')
                ->withErrors(['throttle' => 'Por favor espera un momento antes de enviar otro mensaje.']);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'mensaje' => 'required|string|max:5000',
        ]);

        $submission = ContactSubmission::create([
            'name' => $validated['nombre'],
            'email' => $validated['email'],
            'phone' => $validated['telefono'] ?? null,
            'message' => $validated['mensaje'],
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        $adminEmail = SiteSetting::get('contact', 'email', config('mail.from.address'));

        Mail::to($validated['email'])->send(new ContactAutoReplyMail($validated['nombre']));
        Mail::to($adminEmail)->send(new ContactReceivedMail($submission));

        RateLimiter::hit($key, 60);

        return redirect()->route('contacto')
            ->with('contacto_exito', true)
            ->with('contacto_datos', ['nombre' => $validated['nombre']]);
    }
}
