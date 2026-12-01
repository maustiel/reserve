<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

interface LoanRow {
    id: number;
    reference: string;
    status: string;
    due_at: string;
    borrower_name: string;
    equipment_code: string;
    equipment_name: string;
    category_name: string;
}

defineProps<{
    loans: LoanRow[];
}>();

const statusLabels: Record<string, string> = {
    requested: 'Demandé',
    active: 'En cours',
    returned: 'Clôturé',
    cancelled: 'Annulé',
};

const statusClasses: Record<string, string> = {
    requested: 'bg-ifosup-yellow/25 text-ifosup-navy',
    active: 'bg-ifosup-turquoise/25 text-ifosup-turquoise-dark',
    returned:
        'border border-ifosup-gray-200 bg-ifosup-gray-50 text-ifosup-gray-700',
    cancelled: 'bg-ifosup-pink/40 text-ifosup-red-dark',
};
</script>

<template>
    <Head title="Fiches de prêt — La Réserve" />

    <div class="w-full space-y-8 p-6 text-ifosup-gray-700">
        <!-- En-tête -->
        <div
            class="flex flex-wrap items-center justify-between gap-4 border-b border-ifosup-gray-200 pb-5"
        >
            <div>
                <h1
                    class="font-heading text-2xl font-bold text-ifosup-navy md:text-3xl"
                >
                    Fiches de
                    <span class="text-ifosup-turquoise-dark">prêt</span>
                </h1>
                <p class="mt-1 text-sm text-ifosup-gray-500">
                    Consultez l'historique des fiches et imprimez les constats
                    de prêt.
                </p>
            </div>

            <Link
                href="/manager/dashboard"
                class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-semibold text-ifosup-navy transition hover:border-ifosup-turquoise hover:bg-ifosup-gray-50"
            >
                ← Retour au tableau de bord
            </Link>
        </div>

        <!-- État vide -->
        <p
            v-if="loans.length === 0"
            class="rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-5 text-sm text-ifosup-gray-500"
        >
            Aucune fiche de prêt enregistrée.
        </p>

        <!-- Tableau des fiches -->
        <div
            v-else
            class="overflow-x-auto rounded-2xl border border-ifosup-gray-200 bg-white shadow-xs"
        >
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-ifosup-navy text-white">
                        <th class="px-4 py-3 font-heading font-bold">Fiche</th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Appareil
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Emprunteur
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Retour prévu
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">Statut</th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Impression
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ifosup-gray-200">
                    <tr v-for="loan in loans" :key="loan.id">
                        <td
                            class="px-4 py-3 font-mono text-xs font-bold text-ifosup-navy"
                        >
                            {{ loan.reference }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="font-mono font-semibold text-ifosup-navy"
                            >
                                {{ loan.equipment_code }} —
                                {{ loan.equipment_name }}
                            </span>
                            <span
                                v-if="loan.category_name"
                                class="block text-xs text-ifosup-gray-500"
                            >
                                {{ loan.category_name }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-medium text-ifosup-navy">
                            {{ loan.borrower_name }}
                        </td>
                        <td class="px-4 py-3">{{ loan.due_at }}</td>
                        <td class="px-4 py-3">
                            <span
                                class="inline-block rounded-full px-3 py-1 text-xs font-semibold"
                                :class="
                                    statusClasses[loan.status] ??
                                    'bg-ifosup-gray-50 text-ifosup-gray-700'
                                "
                            >
                                {{ statusLabels[loan.status] ?? loan.status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <Link
                                :href="`/manager/loans/${loan.id}/sheet`"
                                class="inline-block rounded-full bg-ifosup-turquoise px-4 py-1.5 text-xs font-bold text-ifosup-navy transition hover:brightness-95"
                            >
                                Voir / Imprimer
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
