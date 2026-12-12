<x-auth.card title="Verificación">
    <div x-data="{ recovery: false }">
        <p class="mb-5 text-sm text-soft" x-show="!recovery">Ingresa el código de 6 dígitos de tu app de autenticación.</p>
        <p class="mb-5 text-sm text-soft" x-show="recovery" x-cloak>Ingresa uno de tus códigos de recuperación.</p>

        <form method="POST" action="{{ route('two-factor.login.store') }}" class="space-y-5">
            @csrf
            <div x-show="!recovery">
                <label for="code" class="label">Código</label>
                <input id="code" type="text" name="code" inputmode="numeric" autocomplete="one-time-code" autofocus x-bind:disabled="recovery"
                    @class(['field text-center text-xl tracking-[.4em]', 'field-error' => $errors->has('code')])>
                @error('code') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div x-show="recovery" x-cloak>
                <label for="recovery_code" class="label">Código de recuperación</label>
                <input id="recovery_code" type="text" name="recovery_code" autocomplete="one-time-code" x-bind:disabled="!recovery"
                    @class(['field', 'field-error' => $errors->has('recovery_code')])>
                @error('recovery_code') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="btn btn-gold w-full py-4 uppercase tracking-wider">Verificar</button>
            <button type="button" class="block w-full text-center text-sm font-semibold text-muted hover:text-white" @click="recovery = !recovery">
                <span x-show="!recovery">Usar un código de recuperación</span>
                <span x-show="recovery" x-cloak>Usar código de la app</span>
            </button>
        </form>
    </div>
</x-auth.card>
