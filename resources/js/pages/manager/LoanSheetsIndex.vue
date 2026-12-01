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
</script>

<template>
    <Head title="Fiches de prêt" />

    <div class="mx-auto max-w-6xl space-y-6 p-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Fiches de prêt</h1>
            <Link
                href="/manager/dashboard"
                class="rounded border px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100"
            >
                ← Retour au tableau de bord
            </Link>
        </div>

        <p v-if="loans.length === 0" class="text-gray-600">
            Aucune fiche de prêt enregistrée.
        </p>

        <table v-else class="w-full border-collapse border text-left text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Fiche</th>
                    <th class="border p-2">Appareil</th>
                    <th class="border p-2">Emprunteur</th>
                    <th class="border p-2">Retour prévu</th>
                    <th class="border p-2">Statut</th>
                    <th class="border p-2">Impression</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="loan in loans" :key="loan.id">
                    <td class="border p-2 font-mono font-semibold">
                        {{ loan.reference }}
                    </td>
                    <td class="border p-2">
                        {{ loan.equipment_code }} — {{ loan.equipment_name }}
                    </td>
                    <td class="border p-2">{{ loan.borrower_name }}</td>
                    <td class="border p-2">{{ loan.due_at }}</td>
                    <td class="border p-2">
                        {{ statusLabels[loan.status] ?? loan.status }}
                    </td>
                    <td class="border p-2">
                        <Link
                            :href="`/manager/loans/${loan.id}/sheet`"
                            class="underline"
                            >Voir / Imprimer</Link
                        >
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
