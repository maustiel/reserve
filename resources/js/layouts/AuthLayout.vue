<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative flex min-h-svh flex-col items-center justify-center overflow-hidden bg-ifosup-gray-50 p-6 text-ifosup-gray-700 md:p-10"
    >
        <!-- Vague organique navy en haut à droite -->
        <div
            aria-hidden="true"
            class="pointer-events-none absolute top-0 right-0 left-0 z-0 hidden overflow-hidden md:block"
        >
            <svg
                viewBox="0 0 1440 250"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                class="h-44 w-full lg:h-52"
                preserveAspectRatio="none"
            >
                <path
                    d="M360 0H1440V235C1320 165 1170 120 940 112C700 104 530 110 430 62C395 45 375 20 360 0Z"
                    fill="#1e2d55"
                />
            </svg>
        </div>

        <!-- Bulle organique navy en bas à gauche -->
        <div
            aria-hidden="true"
            class="pointer-events-none absolute bottom-0 left-0 z-0 hidden h-44 w-md md:block"
        >
            <svg
                viewBox="0 0 500 180"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                class="h-full w-full"
                preserveAspectRatio="none"
            >
                <path
                    d="M0 24C95 -5 170 20 250 78C330 136 410 155 495 180H0V24Z"
                    fill="#1e2d55"
                />
            </svg>
        </div>

        <!-- Carte de connexion -->
        <div class="relative z-10 w-full max-w-2xl">
            <div
                class="flex flex-col gap-6 rounded-3xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-turquoise bg-white p-8 shadow-md"
            >
                <div class="flex flex-col items-center gap-4 text-center">
                    <Link href="/" class="flex items-center gap-3">
                        <img
                            src="/images/ifosup-logo.svg"
                            alt="IFOSUP Wavre"
                            class="h-9 w-auto"
                        />
                        <span
                            class="border-l border-ifosup-gray-200 pl-3 font-heading text-lg font-bold tracking-tight text-ifosup-navy"
                        >
                            La Réserve
                        </span>
                    </Link>

                    <div class="space-y-1">
                        <h1
                            class="font-heading text-2xl font-bold text-ifosup-navy"
                        >
                            {{ title }}
                        </h1>
                        <p class="text-sm text-ifosup-gray-500">
                            {{ description }}
                        </p>
                    </div>
                </div>

                <slot />

                <div
                    class="border-t border-ifosup-gray-200 pt-4 text-center text-xs text-ifosup-gray-500"
                >
                    <p>
                        Pas encore d'accès ? Demandez votre compte au local
                        A.04.
                    </p>
                    <Link
                        href="/"
                        class="mt-2 inline-block font-semibold text-ifosup-turquoise-dark hover:text-ifosup-navy hover:underline"
                    >
                        ← Retour à l'accueil
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
