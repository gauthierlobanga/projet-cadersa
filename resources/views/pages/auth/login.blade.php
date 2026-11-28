<x-layouts::auth :title="__('Se connecter')">
    <div class="flex flex-col gap-6">
        {{-- En‑tête --}}
        <div class="text-center">
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
                {{ __('Heureux de vous revoir') }}
            </h1>
            <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                {{ __('Connectez‑vous pour accéder à votre espace') }}
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        {{-- Passkey (si activé) --}}
        <x-passkey-verify />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <!-- Email -->
            <flux:input name="email" :label="__('Adresse email')" :value="old('email')" type="email" required
                autofocus autocomplete="email" placeholder="exemple@cadersa.org"
                class="rounded-xl border-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" />

            <!-- Mot de passe -->
            <div class="relative">
                <flux:input name="password" :label="__('Mot de passe')" type="password" required
                    autocomplete="current-password" :placeholder="__('Votre mot de passe')" viewable
                    class="rounded-xl border-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" />

                @if (Route::has('password.request'))
                    <flux:link
                        class="absolute top-0 right-0 text-sm font-medium text-emerald-600 hover:text-emerald-500 dark:text-emerald-400 dark:hover:text-emerald-300"
                        :href="route('password.request')" wire:navigate>
                        {{ __('Mot de passe oublié ?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Se souvenir de moi -->
            <flux:checkbox name="remember" :label="__('Se souvenir de moi')" :checked="old('remember')" />

            <!-- Bouton de connexion -->
            <flux:button type="submit"
                class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-3 transition shadow-sm shadow-emerald-200 dark:shadow-emerald-900/30">
                {{ __('Se connecter') }}
            </flux:button>
        </form>

        @if (filled(config('services.google.client_id')) && filled(config('services.google.client_secret')))
            <div class="flex flex-col gap-4">
                <div class="relative flex items-center justify-center">
                    <span class="absolute inset-x-0 border-t border-zinc-200 dark:border-zinc-700"></span>
                    <span
                        class="relative bg-white px-3 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-900 dark:text-zinc-400">
                        {{ __('Ou continuer avec') }}
                    </span>
                </div>
                <flux:button href="{{ route('auth.google.redirect') }}"
                    class="w-full rounded-xl border border-zinc-200 bg-white py-3 text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:bg-zinc-800">
                    <x-slot name="icon">
                        <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M23.06 12.25C23.06 11.47 22.99 10.72 22.86 10H12.5V14.26H18.42C18.16 15.63 17.38 16.79 16.21 17.57V20.34H19.78C21.86 18.42 23.06 15.6 23.06 12.25Z"
                                fill="#4285F4" />
                            <path
                                d="M12.4997 23C15.4697 23 17.9597 22.02 19.7797 20.34L16.2097 17.57C15.2297 18.23 13.9797 18.63 12.4997 18.63C9.63969 18.63 7.20969 16.7 6.33969 14.1H2.67969V16.94C4.48969 20.53 8.19969 23 12.4997 23Z"
                                fill="#34A853" />
                            <path
                                d="M6.34 14.0899C6.12 13.4299 5.99 12.7299 5.99 11.9999C5.99 11.2699 6.12 10.5699 6.34 9.90995V7.06995H2.68C1.93 8.54995 1.5 10.2199 1.5 11.9999C1.5 13.7799 1.93 15.4499 2.68 16.9299L5.53 14.7099L6.34 14.0899Z"
                                fill="#FBBC05" />
                            <path
                                d="M12.4997 5.38C14.1197 5.38 15.5597 5.94 16.7097 7.02L19.8597 3.87C17.9497 2.09 15.4697 1 12.4997 1C8.19969 1 4.48969 3.47 2.67969 7.07L6.33969 9.91C7.20969 7.31 9.63969 5.38 12.4997 5.38Z"
                                fill="#EA4335" />
                        </svg>
                    </x-slot>
                    <span>{{ __('Continuer avec Google') }}</span>
                </flux:button>
            </div>
        @endif

        {{-- Lien vers l'inscription --}}
        <div class="text-center text-sm text-zinc-500 dark:text-zinc-400">
            <span>{{ __('Pas encore de compte ?') }}</span>
            <flux:link :href="route('register')" wire:navigate
                class="font-semibold text-emerald-600 hover:text-emerald-500 dark:text-emerald-400 dark:hover:text-emerald-300 ml-1">
                {{ __('Créer un compte') }}
            </flux:link>
        </div>
    </div>
</x-layouts::auth>
