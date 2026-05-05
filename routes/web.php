<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

if (env('CMS_ENABLED', false)) {
    Route::get('/', [PageController::class, 'show'])->name('home')->defaults('slug', 'home');
    Route::get('/nosotros', [PageController::class, 'show'])->name('nosotros')->defaults('slug', 'nosotros');
    Route::get('/servicios', [PageController::class, 'show'])->name('servicios')->defaults('slug', 'servicios');
    Route::get('/contacto', [PageController::class, 'show'])->name('contacto')->defaults('slug', 'contacto');
} else {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/nosotros', [HomeController::class, 'nosotros'])->name('nosotros');
    Route::get('/servicios', [HomeController::class, 'servicios'])->name('servicios');
    Route::get('/contacto', [HomeController::class, 'contacto'])->name('contacto');
}

Route::post('/contacto', [ContactController::class, 'enviar'])->name('contacto.enviar');

if (env('CMS_ENABLED', false)) {
    Route::get('/{slug}', [PageController::class, 'show'])->name('page.dynamic')->where('slug', '^(?!admin|livewire).*$');
}

Route::get('/admin/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['es', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('admin.locale.switch');
