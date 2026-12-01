<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

interface Stats {
    pending_count: number;
    active_count: number;
    overdue_count: number;
    out_of_service_count: number;
}

interface CategoryOverdue {
    category_id: number;
    category_name: string;
    active_count: number;
    overdue_count: number;
}

interface DashboardLoan {
    id: number;
    reference: string;
    due_at: string;
    is_overdue: boolean;
    extended_once: boolean;
    borrower_name: string;
    borrower_type: string;
    equipment_code: string;
    equipment_name: string;
    category_name: string;
}

defineProps<{
    stats: Stats;
    overdueByCategory: CategoryOverdue[];
    activeLoans: DashboardLoan[];
}>();

function extendLoan(loanId: number): void {
    router.post(`/manager/loans/${loanId}/extend`);
}
</script>

<template>
    <Head title="Tableau de bord — La Réserve" />

    <div class="w-full space-y-8 p-6 text-ifosup-gray-700">
        <!-- En-tête -->
        <div
            class="flex flex-wrap items-center justify-between gap-4 border-b border-ifosup-gray-200 pb-5"
        >
            <div>
                <h1
                    class="font-heading text-2xl font-bold text-ifosup-navy md:text-3xl"
                >
                    Tableau de
                    <span class="text-ifosup-turquoise-dark">bord</span>
                </h1>
                <p class="mt-1 text-sm text-ifosup-gray-500">
                    Vue d'ensemble des prêts et du matériel — Local A.04
                </p>
            </div>

            <Link
                href="/"
                class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-semibold text-ifosup-navy transition hover:border-ifosup-turquoise hover:bg-ifosup-gray-50"
            >
                ← Retour au site web
            </Link>
        </div>

        <!-- Indicateurs globaux cliquables -->
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            <Link
                href="/manager/handovers"
                class="block rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-turquoise bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-ifosup-turquoise"
            >
                <p class="text-xs font-semibold text-ifosup-gray-500">
                    Demandes en attente
                </p>
                <p
                    class="mt-2 font-heading text-3xl font-bold text-ifosup-navy"
                >
                    {{ stats.pending_count }}
                </p>
                <p
                    class="mt-2 text-xs font-semibold text-ifosup-turquoise-dark"
                >
                    Gérer les remises →
                </p>
            </Link>

            <Link
                href="/manager/loans"
                class="block rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-navy bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-ifosup-navy"
            >
                <p class="text-xs font-semibold text-ifosup-gray-500">
                    Prêts en cours
                </p>
                <p
                    class="mt-2 font-heading text-3xl font-bold text-ifosup-navy"
                >
                    {{ stats.active_count }}
                </p>
                <p
                    class="mt-2 text-xs font-semibold text-ifosup-turquoise-dark"
                >
                    Voir les fiches →
                </p>
            </Link>

            <Link
                href="/manager/returns"
                class="block rounded-2xl border border-t-4 border-ifosup-red/40 border-t-ifosup-red bg-ifosup-pink/25 p-5 shadow-xs transition hover:-translate-y-0.5 hover:bg-ifosup-pink/40"
            >
                <p class="text-xs font-semibold text-ifosup-red-dark">
                    Retards actuels
                </p>
                <p
                    class="mt-2 font-heading text-3xl font-bold text-ifosup-red-dark"
                >
                    {{ stats.overdue_count }}
                </p>
                <p class="mt-2 text-xs font-semibold text-ifosup-red-dark">
                    Enregistrer un retour →
                </p>
            </Link>

            <Link
                href="/manager/equipment"
                class="block rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-yellow bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-ifosup-yellow"
            >
                <p class="text-xs font-semibold text-ifosup-gray-500">
                    Appareils hors service
                </p>
                <p
                    class="mt-2 font-heading text-3xl font-bold text-ifosup-navy"
                >
                    {{ stats.out_of_service_count }}
                </p>
                <p
                    class="mt-2 text-xs font-semibold text-ifosup-turquoise-dark"
                >
                    Voir l'inventaire →
                </p>
            </Link>
        </div>

        <!-- Compteur de retards par catégorie -->
        <section class="space-y-4 rounded-3xl bg-ifosup-gray-50 p-6">
            <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                Retards par catégorie
            </h2>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-3">
                <div
                    v-for="cat in overdueByCategory"
                    :key="cat.category_id"
                    class="flex items-center justify-between rounded-2xl border bg-white p-4 shadow-xs"
                    :class="
                        cat.overdue_count > 0
                            ? 'border-ifosup-red/50 bg-ifosup-pink/20'
                            : 'border-ifosup-gray-200'
                    "
                >
                    <div>
                        <p class="font-heading font-bold text-ifosup-navy">
                            {{ cat.category_name }}
                        </p>
                        <p class="text-xs text-ifosup-gray-500">
                            {{ cat.active_count }} prêt(s) actif(s)
                        </p>
                    </div>
                    <span
                        class="rounded-full px-3 py-1 text-xs font-bold"
                        :class="
                            cat.overdue_count > 0
                                ? 'bg-ifosup-red text-white'
                                : 'bg-ifosup-turquoise/25 text-ifosup-turquoise-dark'
                        "
                    >
                        {{ cat.overdue_count }} retard(s)
                    </span>
                </div>
            </div>
        </section>

        <!-- Liste des prêts actifs & prolongation -->
        <section class="space-y-4">
            <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                Prêts en cours
            </h2>

            <p
                v-if="activeLoans.length === 0"
                class="rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-5 text-sm text-ifosup-gray-500"
            >
                Aucun prêt en cours pour le moment.
            </p>

            <div
                v-else
                class="overflow-x-auto rounded-2xl border border-ifosup-gray-200 bg-white shadow-xs"
            >
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-ifosup-navy text-white">
                            <th class="px-4 py-3 font-heading font-bold">
                                Fiche
                            </th>
                            <th class="px-4 py-3 font-heading font-bold">
                                Catégorie
                            </th>
                            <th class="px-4 py-3 font-heading font-bold">
                                Appareil
                            </th>
                            <th class="px-4 py-3 font-heading font-bold">
                                Emprunteur
                            </th>
                            <th class="px-4 py-3 font-heading font-bold">
                                Retour prévu
                            </th>
                            <th class="px-4 py-3 font-heading font-bold">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ifosup-gray-200">
                        <tr v-for="loan in activeLoans" :key="loan.id">
                            <td
                                class="px-4 py-3 font-mono text-xs font-bold text-ifosup-navy"
                            >
                                {{ loan.reference }}
                            </td>
                            <td class="px-4 py-3">{{ loan.category_name }}</td>
                            <td
                                class="px-4 py-3 font-mono font-semibold text-ifosup-navy"
                            >
                                {{ loan.equipment_code }} —
                                {{ loan.equipment_name }}
                            </td>
                            <td class="px-4 py-3">{{ loan.borrower_name }}</td>
                            <td class="px-4 py-3">
                                <span>{{ loan.due_at }}</span>
                                <span
                                    v-if="loan.is_overdue"
                                    class="ml-2 rounded-full bg-ifosup-pink/40 px-2.5 py-0.5 text-xs font-bold text-ifosup-red-dark"
                                >
                                    En retard
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <button
                                    v-if="
                                        !loan.is_overdue && !loan.extended_once
                                    "
                                    type="button"
                                    class="rounded-full bg-ifosup-navy px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-ifosup-navy/90"
                                    @click="extendLoan(loan.id)"
                                >
                                    Prolonger ({{
                                        loan.borrower_type === 'staff'
                                            ? '+10j'
                                            : '+5j'
                                    }})
                                </button>
                                <span
                                    v-else-if="loan.extended_once"
                                    class="text-xs text-ifosup-gray-500"
                                >
                                    Déjà prolongé
                                </span>
                                <span
                                    v-else
                                    class="text-xs font-semibold text-ifosup-red-dark"
                                >
                                    Retard (non prolongeable)
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
