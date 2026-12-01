<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

interface MyLoan {
    id: number;
    reference: string;
    status: string;
    purpose: string | null;
    due_at: string;
    is_overdue: boolean;
    equipment_code: string;
    equipment_name: string;
    category_name: string;
}

defineProps<{
    loans: MyLoan[];
}>();

const statusLabels: Record<string, string> = {
    requested: 'En attente de remise',
    active: 'En cours',
    returned: 'Rendu',
    cancelled: 'Annulé',
};
</script>

<template>
    <Head title="Mes prêts" />

    <div class="mx-auto max-w-5xl space-y-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold">Mes prêts</h1>

            <Link
                href="/borrower/catalog"
                class="rounded border px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100"
            >
                ← Retour au catalogue
            </Link>
        </div>
        <p v-if="loans.length === 0" class="text-gray-600">
            Vous n'avez encore aucun prêt enregistré.
        </p>

        <table v-else class="w-full border-collapse border text-left text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Fiche</th>
                    <th class="border p-2">Appareil</th>
                    <th class="border p-2">Motif</th>
                    <th class="border p-2">Retour prévu</th>
                    <th class="border p-2">Statut</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="loan in loans" :key="loan.id">
                    <td class="border p-2 font-mono">{{ loan.reference }}</td>
                    <td class="border p-2">
                        <span class="font-mono font-semibold">{{
                            loan.equipment_code
                        }}</span>
                        — {{ loan.equipment_name }}
                    </td>
                    <td class="border p-2">{{ loan.purpose ?? '-' }}</td>
                    <td class="border p-2">{{ loan.due_at }}</td>
                    <td class="border p-2">
                        <span
                            v-if="loan.is_overdue"
                            class="font-semibold text-red-600"
                            >En retard</span
                        >
                        <span v-else>{{
                            statusLabels[loan.status] ?? loan.status
                        }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
