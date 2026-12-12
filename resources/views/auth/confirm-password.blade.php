<x-auth.card title="Confirmar contraseña">
    <p class="mb-5 text-sm text-soft">Por seguridad, confirma tu contraseña para continuar.</p>
    <form method="POST" action="{{ route('password.confirm.store') }}" class="space-y-5">
        @csrf
        <div>
            <label for="password" class="label">Contraseña</label>
            <input id="password" type="password" name="password" required autofocus autocomplete="current-password"
                @class(['field', 'field-error' => $errors->has('password')])>
            @error('password') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn btn-gold w-full py-4 uppercase tracking-wider">Confirmar</button>
    </form>
</x-auth.card>
