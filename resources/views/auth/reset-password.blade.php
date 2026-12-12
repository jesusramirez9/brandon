<x-auth.card title="Nueva contraseña">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div>
            <label for="email" class="label">Correo</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autocomplete="username"
                @class(['field', 'field-error' => $errors->has('email')])>
            @error('email') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="label">Nueva contraseña</label>
            <input id="password" type="password" name="password" required autofocus autocomplete="new-password"
                @class(['field', 'field-error' => $errors->has('password')])>
            @error('password') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="label">Confirmar contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="field">
        </div>
        <button type="submit" class="btn btn-gold w-full py-4 uppercase tracking-wider">Guardar contraseña</button>
    </form>
</x-auth.card>
