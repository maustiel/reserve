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

const statusClasses: Record<string, string> = {
    requested: 'bg-ifosup-yellow/25 text-ifosup-navy',
    active: 'bg-ifosup-turquoise/25 text-ifosup-turquoise-dark',
    returned:
        'border border-ifosup-gray-200 bg-ifosup-gray-50 text-ifosup-gray-700',
    cancelled: 'bg-ifosup-pink/40 text-ifosup-red-dark',
};
</script>

<template>
    <Head title="Mes prêts — La Réserve" />

    <div
        class="mx-auto w-full max-w-7xl space-y-6 p-4 text-ifosup-gray-700 sm:space-y-8 sm:p-6 lg:p-8"
    >
        <!-- En-tête -->
        <div
            class="flex flex-wrap items-center justify-between gap-4 border-b border-ifosup-gray-200 pb-5"
        >
            <div>
                <h1
                    class="font-heading text-2xl font-bold text-ifosup-navy md:text-3xl"
                >
                    Mes <span class="text-ifosup-turquoise-dark">prêts</span>
                </h1>
                <p class="mt-1 text-sm text-ifosup-gray-500">
                    Suivez vos demandes en attente, vos emprunts en cours et
                    votre historique.
                </p>
            </div>

            <Link
                href="/borrower/catalog"
                class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-semibold text-ifosup-navy transition hover:border-ifosup-turquoise hover:bg-ifosup-gray-50"
            >
                ← Retour au catalogue
            </Link>
        </div>

        <!-- État vide -->
        <p
            v-if="loans.length === 0"
            class="rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-5 text-sm text-ifosup-gray-500"
        >
            Vous n'avez encore aucun prêt enregistré.
        </p>

        <!-- Tableau des prêts -->
        <div
            v-else
            class="overflow-x-auto rounded-2xl border border-ifosup-gray-200 bg-white shadow-xs"
        >
            <table class="w-full min-w-2xl border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-ifosup-navy text-white">
                        <th class="px-4 py-3 font-heading font-bold">
                            Référence
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Appareil
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">Motif</th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Retour prévu
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">Statut</th>
                        <th class="px-4 py-3 font-heading font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ifosup-gray-200">
                    <tr v-for="loan in loans" :key="loan.id">
                        <td
                            class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap text-ifosup-navy"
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
                        <td class="px-4 py-3">{{ loan.purpose ?? '-' }}</td>
                        <td
                            class="px-4 py-3 whitespace-nowrap"
                            :class="
                                loan.is_overdue
                                    ? 'font-semibold text-ifosup-red-dark'
                                    : ''
                            "
                        >
                            {{ loan.due_at }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span
                                v-if="loan.is_overdue"
                                class="inline-block rounded-full bg-ifosup-pink/40 px-3 py-1 text-xs font-bold text-ifosup-red-dark"
                            >
                                En retard
                            </span>
                            <span
                                v-else
                                class="inline-block rounded-full px-3 py-1 text-xs font-semibold"
                                :class="
                                    statusClasses[loan.status] ??
                                    'bg-ifosup-gray-50 text-ifosup-gray-700'
                                "
                            >
                                {{ statusLabels[loan.status] ?? loan.status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <Link
                                :href="`/borrower/loans/${loan.id}`"
                                class="inline-flex items-center rounded-full border border-ifosup-gray-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-ifosup-navy transition hover:border-ifosup-turquoise hover:bg-ifosup-gray-50"
                            >
                                Voir la fiche →
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
