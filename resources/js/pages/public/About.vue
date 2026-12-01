<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);
</script>

<template>
    <Head title="À propos — La Réserve" />

    <div class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
        <!-- En-tête commun avec la page d'accueil -->
        <header class="border-b bg-white">
            <div
                class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4"
            >
                <Link href="/" class="text-lg font-bold hover:text-gray-700"
                    >La Réserve</Link
                >

                <div class="flex items-center gap-3 text-sm">
                    <template v-if="user">
                        <Link
                            href="/dashboard"
                            class="rounded bg-black px-4 py-2 font-medium text-white hover:bg-gray-800"
                        >
                            Accéder à mon espace ({{ user.name }})
                        </Link>
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            class="rounded border px-3 py-2 text-gray-700 hover:bg-gray-100"
                        >
                            Déconnexion
                        </Link>
                    </template>
                    <Link
                        v-else
                        href="/login"
                        class="rounded bg-black px-4 py-2 font-medium text-white hover:bg-gray-800"
                    >
                        Se connecter
                    </Link>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-5xl flex-1 space-y-10 px-6 py-12">
            <!-- Introduction -->
            <section class="space-y-4">
                <Link
                    href="/"
                    class="inline-block text-sm text-gray-500 hover:text-gray-900 hover:underline"
                >
                    ← Retour à l'accueil
                </Link>
                <h1 class="text-3xl font-bold tracking-tight">
                    À propos de La Réserve
                </h1>
                <p class="max-w-3xl text-gray-600">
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
            <section class="space-y-4">
                <div>
                    <h2 class="text-xl font-semibold">
                        Comment fonctionne un emprunt ?
                    </h2>
                    <p class="text-sm text-gray-600">
                        Un parcours simple et tracé de la demande jusqu'au
                        retour.
                    </p>
                </div>

                <div
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <div class="rounded border bg-white p-5">
                        <span
                            class="font-mono text-xs font-semibold text-gray-400"
                            >01</span
                        >
                        <h3 class="mt-1 font-semibold">Demande en ligne</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Consultez le catalogue des appareils disponibles
                            aujourd'hui et envoyez votre demande depuis votre
                            espace.
                        </p>
                    </div>
                    <div class="rounded border bg-white p-5">
                        <span
                            class="font-mono text-xs font-semibold text-gray-400"
                            >02</span
                        >
                        <h3 class="mt-1 font-semibold">Remise au local A.04</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Le responsable vérifie les accessoires, prend une
                            photo de départ et valide le constat avec double
                            signature.
                        </p>
                    </div>
                    <div class="rounded border bg-white p-5">
                        <span
                            class="font-mono text-xs font-semibold text-gray-400"
                            >03</span
                        >
                        <h3 class="mt-1 font-semibold">Suivi & prolongation</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Retrouvez vos échéances dans votre espace. Une
                            prolongation unique peut être accordée avant la date
                            de retour.
                        </p>
                    </div>
                    <div class="rounded border bg-white p-5">
                        <span
                            class="font-mono text-xs font-semibold text-gray-400"
                            >04</span
                        >
                        <h3 class="mt-1 font-semibold">Retour & constat</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            À la restitution, l'état de l'appareil est comparé
                            au constat de départ avant de le remettre en
                            circulation.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Infos pratiques & Équipe -->
            <section class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="space-y-3 rounded border bg-white p-6">
                    <h2 class="text-lg font-semibold">
                        Informations pratiques
                    </h2>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li>
                            <strong class="text-gray-900"
                                >Local matériel :</strong
                            >
                            Local A.04
                        </li>
                        <li>
                            <strong class="text-gray-900">Responsable :</strong>
                            Luc Vandamme
                        </li>
                        <li>
                            <strong class="text-gray-900"
                                >Création de compte :</strong
                            >
                            Sur place au local A.04
                        </li>
                        <li>
                            <strong class="text-gray-900"
                                >Durée d'emprunt :</strong
                            >
                            5 jours ouvrables (étudiants) / 10 jours ouvrables
                            (personnel)
                        </li>
                    </ul>
                </div>

                <div class="space-y-3 rounded border bg-white p-6">
                    <h2 class="text-lg font-semibold">Réalisation du projet</h2>
                    <p class="text-sm text-gray-600">
                        Application conçue et développée dans le cadre de la
                        formation à l'<strong class="text-gray-900"
                            >IFOSUP Wavre</strong
                        >
                        avec Laravel, Inertia.js, Vue 3 et Tailwind CSS.
                    </p>
                    <p class="text-sm text-gray-600">
                        <strong class="text-gray-900">Équipe :</strong> Maurin
                        et Sara
                    </p>
                </div>
            </section>
        </main>

        <!-- Pied de page commun -->
        <footer class="border-t bg-white">
            <div
                class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4 text-sm text-gray-600"
            >
                <span>La Réserve — Local A.04</span>
                <div class="flex gap-4">
                    <Link href="/" class="hover:underline">Accueil</Link>
                    <Link
                        href="/a-propos"
                        class="font-medium text-gray-900 hover:underline"
                        >À propos</Link
                    >
                    <Link href="/mentions-legales" class="hover:underline"
                        >Mentions légales</Link
                    >
                </div>
            </div>
        </footer>
    </div>
</template>
