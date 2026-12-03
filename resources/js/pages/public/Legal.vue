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
    <Head title="Mentions légales — La Réserve" />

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

        <!-- En-tête commun -->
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
            class="relative z-10 mx-auto w-full max-w-7xl flex-1 space-y-12 px-4 pt-10 pb-20 sm:px-6 md:pt-16"
        >
            <!-- Titre -->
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
                    Mentions
                    <span class="text-ifosup-turquoise-dark">légales</span>
                </h1>

                <p
                    class="max-w-3xl text-base leading-relaxed text-ifosup-gray-700"
                >
                    Informations légales, cadre pédagogique et politique de
                    gestion des données de l'application interne La Réserve.
                </p>
            </section>

            <!-- Blocs légaux dans le conteneur arrondi IFOSUP -->
            <section
                class="grid grid-cols-1 gap-6 rounded-3xl bg-ifosup-gray-50 p-6 sm:p-8 md:grid-cols-2 md:p-10"
            >
                <article
                    class="space-y-3 rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-turquoise bg-white p-6 shadow-xs"
                >
                    <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                        1. Éditeur & cadre du projet
                    </h2>
                    <p class="text-sm leading-relaxed text-ifosup-gray-700">
                        L'application
                        <strong class="font-semibold text-ifosup-navy"
                            >La Réserve</strong
                        >
                        est un projet pédagogique développé dans le cadre de la
                        formation à l'<strong
                            class="font-semibold text-ifosup-navy"
                            >IFOSUP Wavre</strong
                        >
                        (Belgique).
                    </p>
                    <ul class="space-y-1.5 pt-1 text-sm text-ifosup-gray-700">
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Réalisation :</strong
                            >
                            Maurin et Sara
                        </li>
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Gestion du matériel :</strong
                            >
                            Luc Vandamme — Local A.04
                        </li>
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Usage :</strong
                            >
                            Application interne, sans but commercial
                        </li>
                    </ul>
                </article>

                <article
                    class="space-y-3 rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-yellow bg-white p-6 shadow-xs"
                >
                    <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                        2. Accès & utilisation du service
                    </h2>
                    <p class="text-sm leading-relaxed text-ifosup-gray-700">
                        L'accès à l'espace de prêt est strictement réservé aux
                        étudiants et aux membres du personnel disposant d'un
                        compte créé par le responsable du matériel au local
                        A.04.
                    </p>
                    <p class="text-sm leading-relaxed text-ifosup-gray-700">
                        Tout emprunt est soumis au règlement de prêt (durée
                        maximale de 5 jours ouvrables pour les étudiants, 10
                        jours ouvrables pour le personnel, constats photo et
                        double signature à la remise et au retour).
                    </p>
                </article>

                <article
                    class="space-y-3 rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-navy bg-white p-6 shadow-xs md:col-span-2"
                >
                    <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                        3. Protection des données personnelles (RGPD)
                    </h2>
                    <p class="text-sm leading-relaxed text-ifosup-gray-700">
                        Conformément au Règlement Général sur la Protection des
                        Données (RGPD — Règlement UE 2016/679), les données
                        collectées dans le cadre de La Réserve sont strictement
                        limitées à la gestion des prêts de matériel pédagogique
                        :
                    </p>
                    <ul
                        class="list-disc space-y-1.5 pt-1 pl-5 text-sm leading-relaxed text-ifosup-gray-700"
                    >
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Données traitées :</strong
                            >
                            nom, prénom, adresse e-mail institutionnelle, rôle
                            (emprunteur ou responsable), historique des prêts et
                            photos de constats du matériel.
                        </li>
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Finalité :</strong
                            >
                            suivi des emprunts, gestion des échéances,
                            établissement des fiches de prêt et vérification de
                            l'état du matériel.
                        </li>
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Partage :</strong
                            >
                            aucune donnée n'est vendue ni transmise à des tiers
                            externes.
                        </li>
                        <li>
                            <strong class="font-semibold text-ifosup-navy"
                                >Vos droits :</strong
                            >
                            vous pouvez demander la consultation, la
                            rectification ou la suppression de vos données
                            directement auprès du responsable au local A.04.
                        </li>
                    </ul>
                </article>

                <article
                    class="space-y-3 rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-violet bg-white p-6 shadow-xs"
                >
                    <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                        4. Cookies
                    </h2>
                    <p class="text-sm leading-relaxed text-ifosup-gray-700">
                        Ce site utilise uniquement des cookies techniques
                        strictement nécessaires à son fonctionnement (maintien
                        de la session connectée, sécurité CSRF et préférences
                        d'affichage). Aucun cookie publicitaire ou de suivi
                        tiers n'est déposé.
                    </p>
                </article>

                <article
                    class="space-y-3 rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-turquoise bg-white p-6 shadow-xs"
                >
                    <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                        5. Propriété intellectuelle
                    </h2>
                    <p class="text-sm leading-relaxed text-ifosup-gray-700">
                        Le code source, l'interface et les contenus rédigés pour
                        l'application La Réserve ont été conçus dans le cadre
                        des cours de l'IFOSUP Wavre. L'application s'appuie sur
                        des technologies open source (Laravel, Inertia.js, Vue
                        3, Tailwind CSS) soumises à leurs licences respectives.
                    </p>
                </article>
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
