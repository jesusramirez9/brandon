@php
    $user = auth()->user();
    $status = session('status');
    $messages = [
        'password-updated' => 'Contraseña actualizada.',
        'two-factor-authentication-enabled' => 'Escanea el código QR y confirma para terminar de activar la verificación en dos pasos.',
        'two-factor-authentication-confirmed' => 'Verificación en dos pasos activada.',
        'two-factor-authentication-disabled' => 'Verificación en dos pasos desactivada.',
        'recovery-codes-generated' => 'Se generaron nuevos códigos de recuperación.',
    ];
    $pending = $user->two_factor_secret && ! $user->two_factor_confirmed_at;
    $enabled = $user->two_factor_secret && $user->two_factor_confirmed_at;
@endphp

<x-admin.shell title="Perfil">
    <x-admin.header eyebrow="{{ $user->email }}" title="Perfil" />

    @if ($status && isset($messages[$status]))
        <p class="mb-6 rounded-xl border border-wa/30 bg-wa/10 px-4 py-3 text-sm text-wa" role="status">{{ $messages[$status] }}</p>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Cambiar contraseña --}}
        <section class="card p-6 sm:p-7">
            <h2 class="font-display text-2xl uppercase">Cambiar contraseña</h2>
            <form method="POST" action="{{ route('user-password.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="current_password" class="label">Contraseña actual</label>
                    <input id="current_password" type="password" name="current_password" autocomplete="current-password"
                        @class(['field', 'field-error' => $errors->updatePassword->has('current_password')])>
                    @error('current_password', 'updatePassword') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="label">Nueva contraseña</label>
                    <input id="password" type="password" name="password" autocomplete="new-password"
                        @class(['field', 'field-error' => $errors->updatePassword->has('password')])>
                    @error('password', 'updatePassword') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="label">Confirmar nueva contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="field">
                </div>
                <button type="submit" class="btn btn-gold">Guardar contraseña</button>
            </form>
        </section>

        {{-- Verificación en dos pasos --}}
        <section class="card p-6 sm:p-7">
            <h2 class="font-display text-2xl uppercase">Verificación en dos pasos</h2>
            <p class="mt-2 text-sm text-soft">
                @if ($enabled)
                    <span class="font-semibold text-wa">Activada.</span> Al ingresar se pedirá un código de tu app de autenticación.
                @elseif ($pending)
                    <span class="font-semibold text-gold">Pendiente de confirmar.</span>
                @else
                    Protege el panel con un código temporal (Google Authenticator, Authy, 1Password…).
                @endif
            </p>

            @if ($pending)
                <div class="mt-5 inline-block rounded-xl bg-white p-3">{!! $user->twoFactorQrCodeSvg() !!}</div>
                <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="code" class="label">Código de la app</label>
                        <input id="code" type="text" name="code" inputmode="numeric" autocomplete="one-time-code"
                            @class(['field max-w-xs tracking-[.3em]', 'field-error' => $errors->confirmTwoFactorAuthentication->has('code')])>
                        @error('code', 'confirmTwoFactorAuthentication') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn btn-gold">Confirmar y activar</button>
                </form>
            @endif

            @if ($enabled)
                <div class="mt-5">
                    <p class="label">Códigos de recuperación</p>
                    <p class="mb-3 text-xs text-muted">Guárdalos en un lugar seguro. Cada uno sirve una sola vez si pierdes el teléfono.</p>
                    <div class="grid grid-cols-2 gap-2 rounded-xl bg-ink p-4 font-mono text-sm">
                        @foreach ($user->recoveryCodes() as $code)
                            <span>{{ $code }}</span>
                        @endforeach
                    </div>
                    <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-gold hover:underline">Generar nuevos códigos</button>
                    </form>
                </div>
            @endif

            <div class="mt-6 border-t border-white/10 pt-5">
                @if ($enabled || $pending)
                    <form method="POST" action="{{ route('two-factor.disable') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn border border-danger/40 text-danger hover:bg-danger/10" onclick="return confirm('¿Desactivar la verificación en dos pasos?')">Desactivar</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('two-factor.enable') }}">
                        @csrf
                        <button type="submit" class="btn btn-gold">Activar verificación en dos pasos</button>
                    </form>
                @endif
            </div>
        </section>
    </div>
</x-admin.shell>
