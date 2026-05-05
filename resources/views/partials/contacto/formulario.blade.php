<section class="py-20 bg-white dark:bg-slate-900">
    <div class="max-w-3xl mx-auto px-6">
        <h2 class="text-3xl font-headline font-bold text-center text-slate-800 dark:text-white mb-8">
            Contactanos
        </h2>

        @if (session('contacto_exito'))
            <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">
                ¡Gracias por escribirnos! Te responderemos pronto.
            </div>
        @endif

        <form action="{{ route('contacto.enviar') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nombre" class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1">Nombre</label>
                <input type="text" id="nombre" name="nombre" required maxlength="255"
                       class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-transparent">
                @error('nombre') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1">Email</label>
                <input type="email" id="email" name="email" required maxlength="255"
                       class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-transparent">
                @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="telefono" class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1">Teléfono (opcional)</label>
                <input type="tel" id="telefono" name="telefono" maxlength="20"
                       class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-transparent">
                @error('telefono') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="mensaje" class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1">Mensaje</label>
                <textarea id="mensaje" name="mensaje" rows="5" required maxlength="5000"
                          class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-transparent"></textarea>
                @error('mensaje') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit"
                    class="w-full px-8 py-4 bg-sky-600 text-white font-semibold rounded-lg hover:bg-sky-700 transition-all">
                Enviar mensaje
            </button>
        </form>
    </div>
</section>