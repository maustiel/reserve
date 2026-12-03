<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

interface AuthUser {
    name: string;
}

const page = usePage<{ auth?: { user?: AuthUser | null } }>();
const user = computed(() => page.props.auth?.user ?? null);
</script>

<template>
    <Head title="À propos — La Réserve" />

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

        <!-- En-tête commun avec la page d'accueil -->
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
            <!-- Introduction -->
            <section class="space-y-5">
                <Link
                    href="/"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-ifosup-turquoise-dark hover:underline"
                >
                    ← Retour à l'accueil
                </Link>

                <h1
                    class="font-heading text-3xl leading-tight font-bold text-ifosup-navy md:text-5xl"
                >
                    À propos de
                    <span class="text-ifosup-turquoise-dark">La Réserve</span>
                </h1>

                <p
                    class="max-w-3xl text-base leading-relaxed text-ifosup-gray-700"
                >
                    La Réserve est l'application interne de gestion du prêt de
                    matériel pédagogique de l'IFOSUP Wavre : ordinateurs
                    portables, caméras, kits Arduino, trépieds, micros et
                    projecteurs. Elle permet aux étudiants et au personnel de
                    consulter les appareils disponibles le jour même,
                    d'introduire une demande en ligne et de suivre leurs
                    emprunts en toute transparence.
                </p>
            </section>

            <!-- Fonctionnement en 4 étapes -->
            <section
                class="space-y-6 rounded-3xl bg-ifosup-gray-50 p-6 sm:p-8 md:p-10"
            >
                <div>
                    <h2
                        class="font-heading text-2xl font-bold text-ifosup-turquoise-dark md:text-3xl"
                    >
                        Comment fonctionne un emprunt ?
                    </h2>
                    <p class="mt-1 text-sm font-semibold text-ifosup-navy">
                        Un parcours simple et tracé de la demande jusqu'au
                        retour.
                    </p>
                </div>

                <div
                    class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <article
                        class="rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-turquoise bg-white p-6 shadow-xs"
                    >
                        <span
                            class="font-mono text-xs font-bold text-ifosup-turquoise-dark"
                        >
                            01
                        </span>
                        <h3
                            class="mt-2 font-heading text-base font-bold text-ifosup-navy"
                        >
                            Demande en ligne
                        </h3>
                        <p
                            class="mt-2 text-sm leading-relaxed text-ifosup-gray-700"
                        >
                            Consultez le catalogue des appareils disponibles
                            aujourd'hui et envoyez votre demande depuis votre
                            espace.
                        </p>
                    </article>

                    <article
                        class="rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-yellow bg-white p-6 shadow-xs"
                    >
                        <span
                            class="font-mono text-xs font-bold text-ifosup-navy"
                        >
                            02
                        </span>
                        <h3
                            class="mt-2 font-heading text-base font-bold text-ifosup-navy"
                        >
                            Remise au local A.04
                        </h3>
                        <p
                            class="mt-2 text-sm leading-relaxed text-ifosup-gray-700"
                        >
                            Le responsable vérifie les accessoires, prend une
                            photo de départ et valide le constat avec double
                            signature.
                        </p>
                    </article>

                    <article
                        class="rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-violet bg-white p-6 shadow-xs"
                    >
                        <span
                            class="font-mono text-xs font-bold text-ifosup-violet"
                        >
                            03
                        </span>
                        <h3
                            class="mt-2 font-heading text-base font-bold text-ifosup-navy"
                        >
                            Suivi & prolongation
                        </h3>
                        <p
                            class="mt-2 text-sm leading-relaxed text-ifosup-gray-700"
                        >
                            Retrouvez vos échéances dans votre espace. Une
                            prolongation unique peut être accordée avant la date
                            de retour.
                        </p>
                    </article>

                    <article
                        class="rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-red bg-white p-6 shadow-xs"
                    >
                        <span
                            class="font-mono text-xs font-bold text-ifosup-red-dark"
                        >
                            04
                        </span>
                        <h3
                            class="mt-2 font-heading text-base font-bold text-ifosup-navy"
                        >
                            Retour & constat
                        </h3>
                        <p
                            class="mt-2 text-sm leading-relaxed text-ifosup-gray-700"
                        >
                            À la restitution, l'état de l'appareil est comparé
                            au constat de départ avant de le remettre en
                            circulation.
                        </p>
                    </article>
                </div>
            </section>

            <!-- Infos pratiques & Équipe -->
            <section class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div
                    class="space-y-4 rounded-2xl border border-ifosup-gray-200 bg-white p-6 shadow-xs md:p-8"
                >
                    <h2
                        class="border-b-2 border-ifosup-turquoise pb-2 font-heading text-xl font-bold text-ifosup-navy"
                    >
                        Informations pratiques
                    </h2>
                    <ul class="space-y-2.5 text-sm text-ifosup-gray-700">
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Local matériel :</strong
                            >
                            Local A.04
                        </li>
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Responsable :</strong
                            >
                            Luc Vandamme
                        </li>
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Création de compte :</strong
                            >
                            Sur place au local A.04
                        </li>
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Durée d'emprunt :</strong
                            >
                            5 jours ouvrables (étudiants) / 10 jours ouvrables
                            (personnel)
                        </li>
                    </ul>
                </div>

                <div
                    class="space-y-4 rounded-2xl border border-ifosup-gray-200 bg-white p-6 shadow-xs md:p-8"
                >
                    <h2
                        class="border-b-2 border-ifosup-turquoise pb-2 font-heading text-xl font-bold text-ifosup-navy"
                    >
                        Réalisation du projet
                    </h2>
                    <p class="text-sm leading-relaxed text-ifosup-gray-700">
                        Application conçue et développée dans le cadre de la
                        formation à l'<strong
                            class="font-semibold text-ifosup-navy"
                            >IFOSUP Wavre</strong
                        >
                        avec Laravel, Inertia.js, Vue 3 et Tailwind CSS.
                    </p>
                    <p class="text-sm text-ifosup-gray-700">
                        <strong class="font-semibold text-ifosup-navy"
                            >Équipe :</strong
                        >
                        Maurin et Sara
                    </p>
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
