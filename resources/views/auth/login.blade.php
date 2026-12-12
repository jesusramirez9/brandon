<x-auth.card title="Ingresar">
    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="label">Correo</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                @class(['field', 'field-error' => $errors->has('email')])>
            @error('email') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="label">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                @class(['field', 'field-error' => $errors->has('password')])>
            @error('password') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
            <label class="flex min-h-11 items-center gap-2 text-soft">
                <input type="checkbox" name="remember" class="size-4 accent-[oklch(0.84_0.15_85)]" @checked(old('remember'))> Recordarme
            </label>
            <a href="{{ route('password.request') }}" class="font-semibold text-gold hover:underline">¿Olvidaste tu contraseña?</a>
        </div>
        <button type="submit" class="btn btn-gold w-full py-4 uppercase tracking-wider">Ingresar</button>
    </form>
</x-auth.card>
