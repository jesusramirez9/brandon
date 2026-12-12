<x-auth.card title="Recuperar acceso">
    <p class="mb-5 text-sm text-soft">Escribe tu correo y te enviaremos un enlace para crear una nueva contraseña.</p>
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="label">Correo</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                @class(['field', 'field-error' => $errors->has('email')])>
            @error('email') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn btn-gold w-full py-4 uppercase tracking-wider">Enviar enlace</button>
        <a href="{{ route('login') }}" class="block text-center text-sm font-semibold text-muted hover:text-white">Volver a ingresar</a>
    </form>
</x-auth.card>
