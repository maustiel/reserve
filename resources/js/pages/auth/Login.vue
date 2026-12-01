<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps<{
    status?: string;
    canResetPassword?: boolean;
}>();

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = (): void => {
    form.post('/login', {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <Head title="Connexion — La Réserve" />

    <div class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
        <!-- En-tête commun -->
        <header class="border-b bg-white">
            <div
                class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4"
            >
                <Link href="/" class="text-lg font-bold hover:text-gray-700"
                    >La Réserve</Link
                >

                <Link
                    href="/"
                    class="text-sm text-gray-600 hover:text-gray-900 hover:underline"
                >
                    ← Retour à l'accueil
                </Link>
            </div>
        </header>

        <!-- Carte de connexion -->
        <main
            class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-6 py-12"
        >
            <div class="rounded-lg border bg-white p-8 shadow-sm">
                <div class="mb-6 space-y-1.5">
                    <span
                        class="inline-block rounded bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700"
                    >
                        IFOSUP Wavre · Local A.04
                    </span>
                    <h1 class="text-2xl font-bold tracking-tight">
                        Connexion à votre espace
                    </h1>
                    <p class="text-sm text-gray-600">
                        Accédez au catalogue du matériel disponible ou à la
                        gestion des prêts.
                    </p>
                </div>

                <div
                    v-if="status"
                    class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"
                >
                    {{ status }}
                </div>

                <form class="space-y-5" @submit.prevent="submit">
                    <!-- Adresse e-mail -->
                    <div class="space-y-1.5">
                        <label
                            for="email"
                            class="block text-sm font-medium text-gray-900"
                        >
                            Adresse e-mail
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="prenom.nom@ifosup.be"
                            class="w-full rounded-md border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-black focus:ring-1 focus:ring-black focus:outline-none"
                        />
                        <p
                            v-if="form.errors.email"
                            class="text-xs text-red-600"
                        >
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <!-- Mot de passe -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label
                                for="password"
                                class="block text-sm font-medium text-gray-900"
                            >
                                Mot de passe
                            </label>
                            <Link
                                v-if="canResetPassword"
                                href="/forgot-password"
                                class="text-xs text-gray-600 hover:text-gray-900 hover:underline"
                            >
                                Mot de passe oublié ?
                            </Link>
                        </div>

                        <div class="relative">
                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                placeholder="Votre mot de passe"
                                class="w-full rounded-md border border-gray-300 bg-white py-2 pr-10 pl-3.5 text-sm text-gray-900 placeholder-gray-400 focus:border-black focus:ring-1 focus:ring-black focus:outline-none"
                            />
                            <button
                                type="button"
                                :aria-label="
                                    showPassword
                                        ? 'Masquer le mot de passe'
                                        : 'Afficher le mot de passe'
                                "
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-800"
                                @click="showPassword = !showPassword"
                            >
                                <svg
                                    v-if="!showPassword"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    class="h-4 w-4"
                                >
                                    <path
                                        d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                                    />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg
                                    v-else
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    class="h-4 w-4"
                                >
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                    <path
                                        d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                                    />
                                    <path
                                        d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                                    />
                                    <line x1="2" x2="22" y1="2" y2="22" />
                                </svg>
                            </button>
                        </div>

                        <p
                            v-if="form.errors.password"
                            class="text-xs text-red-600"
                        >
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <!-- Se souvenir de moi -->
                    <div class="flex items-center gap-2">
                        <input
                            id="remember"
                            v-model="form.remember"
                            type="checkbox"
                            class="h-4 w-4 rounded border-gray-300 text-black focus:ring-black"
                        />
                        <label for="remember" class="text-sm text-gray-700">
                            Se souvenir de moi
                        </label>
                    </div>

                    <!-- Bouton de validation -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-md bg-black px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {{
                            form.processing
                                ? 'Connexion en cours...'
                                : 'Se connecter'
                        }}
                    </button>
                </form>
            </div>

            <!-- Note d'information -->
            <p class="mt-4 text-center text-xs text-gray-500">
                Pas encore de compte ? Les accès emprunteurs sont créés
                directement par Luc Vandamme au local A.04.
            </p>
        </main>

        <!-- Pied de page commun -->
        <footer class="border-t bg-white">
            <div
                class="mx-auto flex max-w-5xl flex-col items-center gap-3 px-6 py-5 text-center text-sm text-gray-600 sm:flex-row sm:justify-between sm:text-left"
            >
                <span class="font-medium text-gray-800"
                    >La Réserve — Local A.04</span
                >

                <nav
                    aria-label="Navigation pied de page"
                    class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2"
                >
                    <Link
                        href="/"
                        class="whitespace-nowrap transition hover:text-gray-900 hover:underline"
                    >
                        Accueil
                    </Link>
                    <Link
                        href="/a-propos"
                        class="whitespace-nowrap transition hover:text-gray-900 hover:underline"
                    >
                        À propos
                    </Link>
                    <Link
                        href="/mentions-legales"
                        class="whitespace-nowrap transition hover:text-gray-900 hover:underline"
                    >
                        Mentions légales
                    </Link>
                </nav>
            </div>
        </footer>
    </div>
</template>
