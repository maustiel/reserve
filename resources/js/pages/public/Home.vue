<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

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

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);

const conditionLabel = (condition: string): string => {
    return condition === 'good' ? 'Bon état' : 'Usé';
};
</script>

<template>
    <Head title="La Réserve — Matériel pédagogique" />

    <div class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
        <header class="border-b bg-white">
            <div
                class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4"
            >
                <span class="text-lg font-bold">La Réserve</span>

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
            <!-- Hero -->
            <section class="space-y-4">
                <h1 class="text-3xl font-bold tracking-tight">
                    Emprunt de matériel pédagogique
                </h1>
                <p class="max-w-2xl text-gray-600">
                    Portables, caméras, kits Arduino, trépieds, micros et
                    projecteurs. Consultez le matériel disponible aujourd'hui,
                    envoyez votre demande et suivez vos prêts en ligne.
                </p>

                <div class="flex flex-wrap gap-3 pt-2">
                    <Link
                        v-if="user"
                        href="/dashboard"
                        class="rounded bg-black px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-800"
                    >
                        Ouvrir mon espace
                    </Link>
                    <Link
                        v-else
                        href="/login"
                        class="rounded bg-black px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-800"
                    >
                        Connexion emprunteur / responsable
                    </Link>
                </div>

                <p class="text-xs text-gray-500">
                    Pas encore de compte ? Les accès emprunteurs sont créés
                    directement par Luc Vandamme au local A.04.
                </p>
            </section>

            <!-- Chiffres en direct -->
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded border bg-white p-5">
                    <p class="text-sm text-gray-500">
                        Appareils disponibles aujourd'hui
                    </p>
                    <p class="mt-1 text-3xl font-bold">{{ availableCount }}</p>
                </div>
                <div class="rounded border bg-white p-5">
                    <p class="text-sm text-gray-500">Catégories de matériel</p>
                    <p class="mt-1 text-3xl font-bold">{{ categoriesCount }}</p>
                </div>
            </section>

            <!-- Aperçu du matériel disponible -->
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">
                            Disponible aujourd'hui
                        </h2>
                        <p class="text-sm text-gray-600">
                            Aperçu du matériel prêt à être emprunté au local
                            A.04.
                        </p>
                    </div>
                    <Link
                        :href="user ? '/dashboard' : '/login'"
                        class="text-sm font-medium underline hover:text-gray-600"
                    >
                        {{
                            user
                                ? 'Voir tout le catalogue'
                                : 'Se connecter pour emprunter'
                        }}
                    </Link>
                </div>

                <div
                    v-if="featuredEquipment.length > 0"
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="item in featuredEquipment"
                        :key="item.id"
                        class="flex flex-col justify-between rounded border bg-white p-4"
                    >
                        <div class="space-y-2">
                            <div
                                class="flex items-center justify-between gap-2"
                            >
                                <span
                                    class="font-mono text-xs font-semibold text-gray-500"
                                    >{{ item.inventory_code }}</span
                                >
                                <span
                                    class="rounded px-2 py-0.5 text-xs font-medium"
                                    :class="
                                        item.condition === 'good'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-amber-100 text-amber-800'
                                    "
                                >
                                    {{ conditionLabel(item.condition) }}
                                </span>
                            </div>
                            <h3 class="font-semibold">{{ item.name }}</h3>
                            <p
                                v-if="item.category"
                                class="text-sm text-gray-600"
                            >
                                {{ item.category }}
                            </p>
                        </div>

                        <p
                            v-if="item.location"
                            class="mt-3 text-xs text-gray-500"
                        >
                            Local : {{ item.location }}
                        </p>
                    </div>
                </div>

                <p
                    v-else
                    class="rounded border bg-white p-5 text-sm text-gray-600"
                >
                    Aucun appareil n'est disponible pour le moment.
                </p>
            </section>

            <!-- Rappel des règles du règlement -->
            <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <h2 class="text-xl font-semibold">Règlement d'emprunt</h2>
                    <p class="text-sm text-gray-600">
                        Les règles essentielles à connaître avant d'emprunter du
                        matériel.
                    </p>
                </div>
                <div class="rounded border bg-white p-5">
                    <h2 class="font-semibold">1. Emprunt du jour</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Pas de réservation à l'avance : on demande uniquement un
                        appareil disponible aujourd'hui. Un seul prêt ouvert par
                        appareil.
                    </p>
                </div>
                <div class="rounded border bg-white p-5">
                    <h2 class="font-semibold">2. Durée maximale</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        5 jours ouvrables pour les étudiants, 10 jours ouvrables
                        pour le personnel. Prolongation possible 1 fois avant
                        l'échéance.
                    </p>
                </div>
                <div class="rounded border bg-white p-5">
                    <h2 class="font-semibold">3. Constats photo</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Un constat avec photo et double signature est établi à
                        la remise puis comparé au retour au local A.04.
                    </p>
                </div>
            </section>
        </main>
        <footer class="mt-12 border-t bg-white">
            <div
                class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4 text-sm text-gray-600"
            >
                <span>La Réserve — Local A.04</span>
                <div class="flex gap-4">
                    <Link href="/a-propos" class="hover:underline"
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
