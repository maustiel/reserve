<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

interface AuthUser {
    name: string;
}

interface FeaturedEquipment {
    id: number;
    inventory_code: string;
    name: string;
    condition: string;
    location: string | null;
    category: string | null;
}

defineProps<{
    availableCount: number;
    categoriesCount: number;
    featuredEquipment: FeaturedEquipment[];
}>();

const page = usePage<{ auth?: { user?: AuthUser | null } }>();
const user = computed(() => page.props.auth?.user ?? null);

const conditionLabel = (condition: string): string => {
    return condition === 'good' ? 'Bon état' : 'Usé';
};
</script>

<template>
    <Head title="La Réserve — Matériel pédagogique" />

    <div
        class="relative flex min-h-screen flex-col overflow-x-hidden bg-white text-ifosup-gray-700"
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
                class="h-36 w-full lg:h-44 2xl:h-52"
                preserveAspectRatio="none"
            >
                <path
                    d="M640 0H1440V235C1310 175 1140 138 940 132C780 128 700 105 640 0Z"
                    fill="#1e2d55"
                />
            </svg>
        </div>

        <!-- En-tête -->
        <header class="relative z-10">
            <div
                class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 sm:py-5"
            >
                <Link href="/" class="flex items-center gap-2.5 sm:gap-3">
                    <img
                        src="/images/ifosup-logo.svg"
                        alt="IFOSUP Wavre"
                        class="h-8 w-auto sm:h-9"
                    />
                    <span
                        class="border-l border-ifosup-gray-200 pl-2.5 font-heading text-lg font-bold tracking-tight text-ifosup-navy sm:pl-3 sm:text-xl"
                    >
                        La Réserve
                    </span>
                </Link>

                <div
                    class="flex flex-wrap items-center gap-2 rounded-full bg-ifosup-navy px-2.5 py-1.5 text-xs sm:gap-3 sm:text-sm md:bg-transparent md:p-0"
                >
                    <template v-if="user">
                        <Link
                            href="/dashboard"
                            class="rounded-full bg-ifosup-turquoise px-4 py-1.5 font-semibold text-ifosup-navy transition hover:brightness-95 sm:px-5 sm:py-2"
                        >
                            Mon espace<span class="hidden sm:inline">
                                ({{ user.name }})</span
                            >
                        </Link>
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            class="rounded-full border border-white/60 px-3 py-1.5 font-medium text-white transition hover:bg-white/10 sm:px-4 sm:py-2"
                        >
                            Déconnexion
                        </Link>
                    </template>
                    <Link
                        v-else
                        href="/login"
                        class="rounded-full bg-ifosup-turquoise px-4 py-1.5 font-semibold text-ifosup-navy transition hover:brightness-95 sm:px-5 sm:py-2"
                    >
                        Se connecter
                    </Link>
                </div>
            </div>
        </header>

        <!-- Contenu principal -->
        <main
            class="relative z-10 mx-auto w-full max-w-7xl flex-1 space-y-16 px-4 pt-10 pb-20 sm:px-6 md:pt-16"
        >
            <!-- Hero -->
            <section
                class="grid grid-cols-1 items-center gap-10 md:grid-cols-12"
            >
                <div class="space-y-6 md:col-span-7">
                    <h1
                        class="font-heading text-3xl leading-tight font-bold text-ifosup-navy md:text-5xl"
                    >
                        Emprunt de matériel
                        <span class="text-ifosup-turquoise-dark"
                            >pédagogique</span
                        >
                    </h1>

                    <p
                        class="max-w-xl text-base leading-relaxed text-ifosup-gray-700"
                    >
                        Portables, caméras, kits Arduino, trépieds, micros et
                        projecteurs. Consultez le matériel disponible
                        aujourd'hui, envoyez votre demande et suivez vos prêts
                        en ligne.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        <Link
                            :href="user ? '/dashboard' : '/login'"
                            class="inline-flex items-center gap-2 rounded-full bg-ifosup-navy px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-ifosup-navy/90"
                        >
                            {{
                                user
                                    ? 'Ouvrir mon espace'
                                    : 'Connexion emprunteur / responsable'
                            }}
                            <span aria-hidden="true">→</span>
                        </Link>
                    </div>

                    <p class="text-sm text-ifosup-gray-500">
                        Pas encore de compte ? Les accès emprunteurs sont créés
                        directement par Luc Vandamme au local A.04.
                    </p>
                </div>

                <!-- Encart chiffres en direct -->
                <div class="md:col-span-5">
                    <div
                        class="overflow-hidden rounded-3xl border border-ifosup-gray-200 bg-ifosup-gray-50 shadow-md"
                    >
                        <div
                            class="grid grid-cols-2 divide-x divide-ifosup-gray-200 p-6"
                        >
                            <div class="pr-4">
                                <p
                                    class="text-xs font-medium text-ifosup-gray-500"
                                >
                                    Appareils disponibles aujourd'hui
                                </p>
                                <p
                                    class="mt-2 font-heading text-4xl font-bold text-ifosup-navy"
                                >
                                    {{ availableCount }}
                                </p>
                            </div>
                            <div class="pl-6">
                                <p
                                    class="text-xs font-medium text-ifosup-gray-500"
                                >
                                    Catégories de matériel
                                </p>
                                <p
                                    class="mt-2 font-heading text-4xl font-bold text-ifosup-navy"
                                >
                                    {{ categoriesCount }}
                                </p>
                            </div>
                        </div>
                        <div
                            class="bg-ifosup-turquoise px-6 py-3 text-xs font-semibold text-ifosup-navy"
                        >
                            Local A.04 — Retrait et retour sur place avec
                            constat
                        </div>
                    </div>
                </div>
            </section>

            <!-- Aperçu du matériel disponible -->
            <section
                class="space-y-6 rounded-3xl bg-ifosup-gray-50 p-6 sm:p-8 md:p-10"
            >
                <div>
                    <h2
                        class="font-heading text-2xl font-bold text-ifosup-turquoise-dark md:text-3xl"
                    >
                        Disponible aujourd'hui
                    </h2>
                    <p class="mt-1 text-sm font-semibold text-ifosup-navy">
                        Aperçu du matériel prêt à être emprunté au local A.04.
                    </p>
                </div>

                <div
                    v-if="featuredEquipment.length > 0"
                    class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="item in featuredEquipment"
                        :key="item.id"
                        class="flex flex-col justify-between rounded-2xl border border-ifosup-gray-200 bg-white p-5 shadow-xs transition hover:border-ifosup-turquoise"
                    >
                        <div class="space-y-2.5">
                            <div
                                class="flex items-center justify-between gap-2"
                            >
                                <span
                                    class="font-mono text-xs font-bold text-ifosup-gray-500"
                                >
                                    {{ item.inventory_code }}
                                </span>
                                <span
                                    class="rounded-full px-3 py-0.5 text-xs font-semibold"
                                    :class="
                                        item.condition === 'good'
                                            ? 'bg-ifosup-turquoise/25 text-ifosup-turquoise-dark'
                                            : 'bg-ifosup-yellow/25 text-ifosup-navy'
                                    "
                                >
                                    {{ conditionLabel(item.condition) }}
                                </span>
                            </div>

                            <h3
                                class="font-heading text-base font-bold text-ifosup-navy"
                            >
                                {{ item.name }}
                            </h3>

                            <p
                                v-if="item.category"
                                class="text-sm text-ifosup-gray-700"
                            >
                                {{ item.category }}
                            </p>
                        </div>

                        <p
                            v-if="item.location"
                            class="mt-4 border-t border-ifosup-gray-200 pt-3 text-xs font-medium text-ifosup-gray-500"
                        >
                            Local : {{ item.location }}
                        </p>
                    </article>
                </div>

                <p
                    v-else
                    class="rounded-2xl border border-ifosup-gray-200 bg-white p-5 text-sm text-ifosup-gray-500"
                >
                    Aucun appareil n'est disponible pour le moment.
                </p>

                <div class="pt-2">
                    <Link
                        :href="user ? '/dashboard' : '/login'"
                        class="inline-flex items-center gap-2 rounded-full bg-ifosup-navy px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-ifosup-navy/90"
                    >
                        {{
                            user
                                ? 'Voir tout le catalogue'
                                : 'Se connecter pour voir tout le catalogue'
                        }}
                        <span aria-hidden="true">→</span>
                    </Link>
                </div>
            </section>

            <!-- Rappel des règles du règlement -->
            <section class="space-y-6">
                <div>
                    <h2
                        class="font-heading text-2xl font-bold text-ifosup-turquoise-dark md:text-3xl"
                    >
                        Règlement d'emprunt
                    </h2>
                    <p class="mt-1 text-sm font-semibold text-ifosup-navy">
                        Les règles essentielles à connaître avant d'emprunter du
                        matériel.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <article
                        class="rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-turquoise bg-white p-6 shadow-xs"
                    >
                        <h3
                            class="font-heading text-lg font-bold text-ifosup-navy"
                        >
                            1. Emprunt du jour
                        </h3>
                        <p
                            class="mt-3 text-sm leading-relaxed text-ifosup-gray-700"
                        >
                            Pas de réservation à l'avance : on demande
                            uniquement un appareil disponible aujourd'hui. Un
                            seul prêt ouvert par appareil.
                        </p>
                    </article>

                    <article
                        class="rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-yellow bg-white p-6 shadow-xs"
                    >
                        <h3
                            class="font-heading text-lg font-bold text-ifosup-navy"
                        >
                            2. Durée maximale
                        </h3>
                        <p
                            class="mt-3 text-sm leading-relaxed text-ifosup-gray-700"
                        >
                            5 jours ouvrables pour les étudiants, 10 jours
                            ouvrables pour le personnel. Prolongation possible 1
                            fois avant l'échéance.
                        </p>
                    </article>

                    <article
                        class="rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-violet bg-white p-6 shadow-xs"
                    >
                        <h3
                            class="font-heading text-lg font-bold text-ifosup-navy"
                        >
                            3. Constats photo
                        </h3>
                        <p
                            class="mt-3 text-sm leading-relaxed text-ifosup-gray-700"
                        >
                            Un constat avec photo et double signature est établi
                            à la remise puis comparé au retour au local A.04.
                        </p>
                    </article>
                </div>
            </section>
        </main>

        <!-- Pied de page avec bulle organique navy en bas à gauche -->
        <footer
            class="relative mt-auto overflow-hidden border-t border-ifosup-gray-200 bg-ifosup-navy text-white md:bg-white md:text-ifosup-navy"
        >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 left-0 z-0 hidden md:block md:w-1/2 xl:w-3/5"
            >
                <svg
                    viewBox="0 0 600 180"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-full w-full"
                    preserveAspectRatio="none"
                >
                    <path
                        d="M0 18C150 -4 300 0 390 22C470 42 525 125 600 180H0V18Z"
                        fill="#1e2d55"
                    />
                </svg>
            </div>

            <div
                class="relative z-10 mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-8 sm:px-6 md:flex-row md:items-end md:py-10"
            >
                <div class="space-y-2 text-white">
                    <img
                        src="/images/ifosup-logo-blanc.svg"
                        alt="IFOSUP Wavre"
                        class="h-8 w-auto"
                    />
                    <p class="text-xs text-white/85">La Réserve — Local A.04</p>
                </div>

                <div
                    class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-medium text-white md:text-ifosup-navy"
                >
                    <Link
                        href="/"
                        class="hover:text-ifosup-turquoise hover:underline md:hover:text-ifosup-turquoise-dark"
                    >
                        Accueil
                    </Link>
                    <Link
                        href="/a-propos"
                        class="hover:text-ifosup-turquoise hover:underline md:hover:text-ifosup-turquoise-dark"
                    >
                        À propos
                    </Link>
                    <Link
                        href="/mentions-legales"
                        class="hover:text-ifosup-turquoise hover:underline md:hover:text-ifosup-turquoise-dark"
                    >
                        Mentions légales
                    </Link>
                </div>
            </div>
        </footer>
    </div>
</template>
