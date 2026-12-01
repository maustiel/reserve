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

    <div class="space-y-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold">Tableau de bord</h1>

            <Link
                href="/"
                class="rounded border px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100"
            >
                ← Retour au site web
            </Link>
        </div>

        <!-- Indicateurs globaux cliquables -->
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            <Link
                href="/manager/handovers"
                class="block rounded border p-4 transition hover:border-gray-400 hover:bg-gray-50"
            >
                <p class="text-sm text-gray-600">Demandes en attente</p>
                <p class="text-2xl font-bold">{{ stats.pending_count }}</p>
                <p class="mt-1 text-xs text-gray-500">Gérer les remises →</p>
            </Link>

            <Link
                href="/manager/loans"
                class="block rounded border p-4 transition hover:border-gray-400 hover:bg-gray-50"
            >
                <p class="text-sm text-gray-600">Prêts en cours</p>
                <p class="text-2xl font-bold">{{ stats.active_count }}</p>
                <p class="mt-1 text-xs text-gray-500">Voir les fiches →</p>
            </Link>

            <Link
                href="/manager/returns"
                class="block rounded border border-red-200 bg-red-50 p-4 transition hover:border-red-400 hover:bg-red-100"
            >
                <p class="text-sm text-red-700">Retards actuels</p>
                <p class="text-2xl font-bold text-red-700">
                    {{ stats.overdue_count }}
                </p>
                <p class="mt-1 text-xs text-red-600">Enregistrer un retour →</p>
            </Link>

            <Link
                href="/manager/equipment"
                class="block rounded border p-4 transition hover:border-gray-400 hover:bg-gray-50"
            >
                <p class="text-sm text-gray-600">Appareils hors service</p>
                <p class="text-2xl font-bold">
                    {{ stats.out_of_service_count }}
                </p>
                <p class="mt-1 text-xs text-gray-500">Voir l'inventaire →</p>
            </Link>
        </div>

        <!-- Compteur de retards par catégorie -->
        <div class="space-y-3">
            <h2 class="text-lg font-semibold">Retards par catégorie</h2>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                <div
                    v-for="cat in overdueByCategory"
                    :key="cat.category_id"
                    class="flex items-center justify-between rounded border p-3"
                    :class="
                        cat.overdue_count > 0 ? 'border-red-300 bg-red-50' : ''
                    "
                >
                    <div>
                        <p class="font-semibold">{{ cat.category_name }}</p>
                        <p class="text-xs text-gray-600">
                            {{ cat.active_count }} prêt(s) actif(s)
                        </p>
                    </div>
                    <span
                        class="font-bold"
                        :class="
                            cat.overdue_count > 0
                                ? 'text-red-700'
                                : 'text-green-700'
                        "
                    >
                        {{ cat.overdue_count }} retard(s)
                    </span>
                </div>
            </div>
        </div>

        <!-- Liste des prêts actifs & prolongation -->
        <div class="space-y-3">
            <h2 class="text-lg font-semibold">Prêts en cours</h2>

            <p v-if="activeLoans.length === 0" class="text-gray-600">
                Aucun prêt en cours pour le moment.
            </p>

            <table
                v-else
                class="w-full border-collapse border text-left text-sm"
            >
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-2">Fiche</th>
                        <th class="border p-2">Catégorie</th>
                        <th class="border p-2">Appareil</th>
                        <th class="border p-2">Emprunteur</th>
                        <th class="border p-2">Retour prévu</th>
                        <th class="border p-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="loan in activeLoans" :key="loan.id">
                        <td class="border p-2 font-mono">
                            {{ loan.reference }}
                        </td>
                        <td class="border p-2">{{ loan.category_name }}</td>
                        <td class="border p-2 font-mono font-semibold">
                            {{ loan.equipment_code }} —
                            {{ loan.equipment_name }}
                        </td>
                        <td class="border p-2">{{ loan.borrower_name }}</td>
                        <td class="border p-2">
                            <span>{{ loan.due_at }}</span>
                            <span
                                v-if="loan.is_overdue"
                                class="ml-2 font-semibold text-red-600"
                                >En retard</span
                            >
                        </td>
                        <td class="border p-2">
                            <button
                                v-if="!loan.is_overdue && !loan.extended_once"
                                type="button"
                                class="rounded border px-3 py-1 hover:bg-gray-100"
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
                                class="text-xs text-gray-500"
                                >Déjà prolongé</span
                            >
                            <span v-else class="text-xs text-red-600"
                                >Retard (non prolongeable)</span
                            >
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
