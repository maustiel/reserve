<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);
</script>

<template>
    <Head title="Mentions légales — La Réserve" />

    <div class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
        <!-- En-tête commun -->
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

        <main class="mx-auto w-full max-w-5xl flex-1 space-y-8 px-6 py-12">
            <!-- Titre -->
            <section class="space-y-3">
                <Link
                    href="/"
                    class="inline-block text-sm text-gray-500 hover:text-gray-900 hover:underline"
                >
                    ← Retour à l'accueil
                </Link>
                <h1 class="text-3xl font-bold tracking-tight">
                    Mentions légales
                </h1>
                <p class="max-w-3xl text-sm text-gray-600">
                    Informations légales, cadre pédagogique et politique de
                    gestion des données de l'application interne La Réserve.
                </p>
            </section>

            <!-- Blocs légaux -->
            <section class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="space-y-2 rounded border bg-white p-6">
                    <h2 class="text-lg font-semibold">
                        1. Éditeur & cadre du projet
                    </h2>
                    <p class="text-sm text-gray-600">
                        L'application
                        <strong class="text-gray-900">La Réserve</strong> est un
                        projet pédagogique développé dans le cadre de la
                        formation à l'<strong class="text-gray-900"
                            >IFOSUP Wavre</strong
                        >
                        (Belgique).
                    </p>
                    <ul class="space-y-1 pt-1 text-sm text-gray-600">
                        <li>
                            <strong class="text-gray-900">Réalisation :</strong>
                            Maurin et Sara
                        </li>
                        <li>
                            <strong class="text-gray-900"
                                >Gestion du matériel :</strong
                            >
                            Luc Vandamme — Local A.04
                        </li>
                        <li>
                            <strong class="text-gray-900">Usage :</strong>
                            Application interne, sans but commercial
                        </li>
                    </ul>
                </div>

                <div class="space-y-2 rounded border bg-white p-6">
                    <h2 class="text-lg font-semibold">
                        2. Accès & utilisation du service
                    </h2>
                    <p class="text-sm text-gray-600">
                        L'accès à l'espace de prêt est strictement réservé aux
                        étudiants et aux membres du personnel disposant d'un
                        compte créé par le responsable du matériel au local
                        A.04.
                    </p>
                    <p class="text-sm text-gray-600">
                        Tout emprunt est soumis au règlement de prêt (durée
                        maximale de 5 jours ouvrables pour les étudiants, 10
                        jours ouvrables pour le personnel, constats photo et
                        double signature à la remise et au retour).
                    </p>
                </div>

                <div
                    class="space-y-2 rounded border bg-white p-6 md:col-span-2"
                >
                    <h2 class="text-lg font-semibold">
                        3. Protection des données personnelles (RGPD)
                    </h2>
                    <p class="text-sm text-gray-600">
                        Conformément au Règlement Général sur la Protection des
                        Données (RGPD — Règlement UE 2016/679), les données
                        collectées dans le cadre de La Réserve sont strictement
                        limitées à la gestion des prêts de matériel pédagogique
                        :
                    </p>
                    <ul
                        class="list-disc space-y-1 pt-1 pl-5 text-sm text-gray-600"
                    >
                        <li>
                            <strong class="text-gray-900"
                                >Données traitées :</strong
                            >
                            nom, prénom, adresse e-mail institutionnelle, rôle
                            (emprunteur ou responsable), historique des prêts et
                            photos de constats du matériel.
                        </li>
                        <li>
                            <strong class="text-gray-900">Finalité :</strong>
                            suivi des emprunts, gestion des échéances,
                            établissement des fiches de prêt et vérification de
                            l'état du matériel.
                        </li>
                        <li>
                            <strong class="text-gray-900">Partage :</strong>
                            aucune donnée n'est vendue ni transmise à des tiers
                            externes.
                        </li>
                        <li>
                            <strong class="text-gray-900">Vos droits :</strong>
                            vous pouvez demander la consultation, la
                            rectification ou la suppression de vos données
                            directement auprès du responsable au local A.04.
                        </li>
                    </ul>
                </div>

                <div class="space-y-2 rounded border bg-white p-6">
                    <h2 class="text-lg font-semibold">4. Cookies</h2>
                    <p class="text-sm text-gray-600">
                        Ce site utilise uniquement des cookies techniques
                        strictement nécessaires à son fonctionnement (maintien
                        de la session connectée, sécurité CSRF et préférences
                        d'affichage). Aucun cookie publicitaire ou de suivi
                        tiers n'est déposé.
                    </p>
                </div>

                <div class="space-y-2 rounded border bg-white p-6">
                    <h2 class="text-lg font-semibold">
                        5. Propriété intellectuelle
                    </h2>
                    <p class="text-sm text-gray-600">
                        Le code source, l'interface et les contenus rédigés pour
                        l'application La Réserve ont été conçus dans le cadre
                        des cours de l'IFOSUP Wavre. L'application s'appuie sur
                        des technologies open source (Laravel, Inertia.js, Vue
                        3, Tailwind CSS) soumises à leurs licences respectives.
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
                    <Link href="/a-propos" class="hover:underline"
                        >À propos</Link
                    >
                    <Link
                        href="/mentions-legales"
                        class="font-medium text-gray-900 hover:underline"
                        >Mentions légales</Link
                    >
                </div>
            </div>
        </footer>
    </div>
</template>
