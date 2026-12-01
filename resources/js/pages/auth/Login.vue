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

    <div class="space-y-5">
        <div class="space-y-1.5 text-center">
            <span
                class="inline-block rounded-full bg-ifosup-turquoise/20 px-3 py-0.5 text-xs font-semibold text-ifosup-turquoise-dark"
            >
                IFOSUP Wavre · Local A.04
            </span>
            <h1 class="font-heading text-2xl font-bold text-ifosup-navy">
                Connexion à votre
                <span class="text-ifosup-turquoise-dark">espace</span>
            </h1>
            <p class="text-sm text-ifosup-gray-500">
                Accédez au catalogue du matériel disponible ou à la gestion des
                prêts.
            </p>
        </div>

        <div
            v-if="status"
            class="rounded-xl border border-ifosup-turquoise bg-ifosup-turquoise/15 px-4 py-3 text-sm font-medium text-ifosup-turquoise-dark"
        >
            {{ status }}
        </div>

        <form class="space-y-4" @submit.prevent="submit">
            <!-- Adresse e-mail -->
            <div class="space-y-1.5">
                <label
                    for="email"
                    class="block text-sm font-semibold text-ifosup-navy"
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
                    class="w-full rounded-xl border border-ifosup-gray-200 bg-white px-3.5 py-2.5 text-sm text-ifosup-gray-700 placeholder:text-ifosup-gray-500/70 focus:border-ifosup-turquoise focus:ring-1 focus:ring-ifosup-turquoise focus:outline-none"
                />
                <p
                    v-if="form.errors.email"
                    class="text-xs text-ifosup-red-dark"
                >
                    {{ form.errors.email }}
                </p>
            </div>

            <!-- Mot de passe -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label
                        for="password"
                        class="block text-sm font-semibold text-ifosup-navy"
                    >
                        Mot de passe
                    </label>
                    <Link
                        v-if="canResetPassword"
                        href="/forgot-password"
                        class="text-xs font-medium text-ifosup-turquoise-dark hover:text-ifosup-navy hover:underline"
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
                        class="w-full rounded-xl border border-ifosup-gray-200 bg-white py-2.5 pr-10 pl-3.5 text-sm text-ifosup-gray-700 placeholder:text-ifosup-gray-500/70 focus:border-ifosup-turquoise focus:ring-1 focus:ring-ifosup-turquoise focus:outline-none"
                    />
                    <button
                        type="button"
                        :aria-label="
                            showPassword
                                ? 'Masquer le mot de passe'
                                : 'Afficher le mot de passe'
                        "
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-ifosup-gray-500 hover:text-ifosup-navy"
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
                    class="text-xs text-ifosup-red-dark"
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
                    class="h-4 w-4 rounded accent-ifosup-navy"
                />
                <label
                    for="remember"
                    class="cursor-pointer text-sm text-ifosup-gray-700"
                >
                    Se souvenir de moi
                </label>
            </div>

            <!-- Bouton de validation -->
            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-full bg-ifosup-navy px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-ifosup-navy/90 disabled:cursor-not-allowed disabled:opacity-60"
            >
                {{ form.processing ? 'Connexion en cours...' : 'Se connecter' }}
            </button>
        </form>
    </div>
</template>
