<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

interface LoanSummary {
    id: number;
    reference: string;
    status: string;
    due_at: string;
    equipment: { inventory_code: string; name: string };
}

interface Borrower {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    borrower_type: string | null;
    section_or_service: string | null;
    loans_count: number;
    loans: LoanSummary[];
}

defineProps<{
    borrowers: Borrower[];
}>();

const page = usePage<{
    errors?: Record<string, string>;
    flash?: { success?: string | null };
}>();
const deleteError = computed(() => page.props.errors?.borrower ?? null);
const successMessage = computed(() => page.props.flash?.success ?? null);

const typeLabels: Record<string, string> = {
    student: 'Étudiant',
    staff: 'Personnel / Professeur',
    other: 'Autre',
};

const statusLabels: Record<string, string> = {
    requested: 'En attente',
    active: 'En cours',
    returned: 'Rendu',
    cancelled: 'Annulé',
};

const form = useForm({
    name: '',
    email: '',
    phone: '',
    borrower_type: 'student',
    section_or_service: '',
    password: '',
});

function submit(): void {
    form.post('/manager/borrowers', {
        onSuccess: () => form.reset(),
    });
}

function deleteBorrower(id: number, name: string): void {
    if (!window.confirm(`Supprimer définitivement le compte de ${name} ?`)) {
        return;
    }

    router.delete(`/manager/borrowers/${id}`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Gestion des emprunteurs — La Réserve" />

    <div
        class="mx-auto w-full max-w-7xl space-y-6 p-4 text-ifosup-gray-700 sm:space-y-8 sm:p-6 lg:p-8"
    >
        <!-- En-tête -->
        <div class="border-b border-ifosup-gray-200 pb-5">
            <h1
                class="font-heading text-2xl font-bold text-ifosup-navy md:text-3xl"
            >
                Gestion des
                <span class="text-ifosup-turquoise-dark">emprunteurs</span>
            </h1>
            <p class="mt-1 text-sm text-ifosup-gray-500">
                Créez les comptes des étudiants et du personnel ou supprimez un
                compte inactif.
            </p>
        </div>

        <!-- Formulaire création compte emprunteur -->
        <form
            class="grid grid-cols-1 gap-4 rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-5 shadow-xs sm:p-6 md:grid-cols-3"
            @submit.prevent="submit"
        >
            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    Nom complet
                </label>
                <input
                    v-model="form.name"
                    type="text"
                    placeholder="Ex: Aylin Demir"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white px-3 py-2 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    required
                />
                <p
                    v-if="form.errors.name"
                    class="mt-1 text-xs font-medium text-ifosup-red-dark"
                >
                    {{ form.errors.name }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    E-mail
                </label>
                <input
                    v-model="form.email"
                    type="email"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white px-3 py-2 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    required
                />
                <p
                    v-if="form.errors.email"
                    class="mt-1 text-xs font-medium text-ifosup-red-dark"
                >
                    {{ form.errors.email }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    Téléphone
                </label>
                <input
                    v-model="form.phone"
                    type="text"
                    placeholder="0470/00.00.00"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white px-3 py-2 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    required
                />
                <p
                    v-if="form.errors.phone"
                    class="mt-1 text-xs font-medium text-ifosup-red-dark"
                >
                    {{ form.errors.phone }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    Qualité
                </label>
                <select
                    v-model="form.borrower_type"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white px-3 py-2 text-sm focus:border-ifosup-turquoise focus:outline-none"
                >
                    <option
                        v-for="(label, key) in typeLabels"
                        :key="key"
                        :value="key"
                    >
                        {{ label }}
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    Section ou service
                </label>
                <input
                    v-model="form.section_or_service"
                    type="text"
                    placeholder="Ex: BES Webdev 2e"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white px-3 py-2 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    required
                />
                <p
                    v-if="form.errors.section_or_service"
                    class="mt-1 text-xs font-medium text-ifosup-red-dark"
                >
                    {{ form.errors.section_or_service }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    Mot de passe initial
                </label>
                <input
                    v-model="form.password"
                    type="password"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white px-3 py-2 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    required
                />
                <p
                    v-if="form.errors.password"
                    class="mt-1 text-xs font-medium text-ifosup-red-dark"
                >
                    {{ form.errors.password }}
                </p>
            </div>

            <div class="pt-1 md:col-span-3">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-full bg-ifosup-navy px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-ifosup-navy/90 disabled:opacity-50"
                >
                    Créer le compte emprunteur
                </button>
            </div>
        </form>
        <!-- Message de confirmation -->
        <p
            v-if="successMessage"
            class="rounded-2xl border border-ifosup-turquoise bg-ifosup-turquoise/15 px-4 py-3 text-sm font-medium text-ifosup-navy"
        >
            {{ successMessage }}
        </p>
        <!-- Message d'erreur de suppression -->
        <p
            v-if="deleteError"
            class="rounded-2xl border border-ifosup-red/40 bg-ifosup-pink/25 px-4 py-3 text-sm font-medium text-ifosup-red-dark"
        >
            {{ deleteError }}
        </p>

        <!-- État vide -->
        <p
            v-if="borrowers.length === 0"
            class="rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-5 text-sm text-ifosup-gray-500"
        >
            Aucun compte emprunteur enregistré pour le moment.
        </p>

        <!-- Liste des emprunteurs et de leurs prêts -->
        <div
            v-else
            class="overflow-x-auto rounded-2xl border border-ifosup-gray-200 bg-white shadow-xs"
        >
            <table class="w-full min-w-2xl border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-ifosup-navy text-white">
                        <th class="px-4 py-3 font-heading font-bold">Nom</th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Qualité
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Section / Service
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Contact
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Prêts ({{
                                borrowers.reduce(
                                    (sum, b) => sum + b.loans_count,
                                    0,
                                )
                            }})
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ifosup-gray-200">
                    <tr v-for="borrower in borrowers" :key="borrower.id">
                        <td
                            class="px-4 py-3 font-semibold whitespace-nowrap text-ifosup-navy"
                        >
                            {{ borrower.name }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            {{
                                typeLabels[borrower.borrower_type ?? ''] ?? '-'
                            }}
                        </td>
                        <td class="px-4 py-3">
                            {{ borrower.section_or_service ?? '-' }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div>{{ borrower.email }}</div>
                            <div class="text-xs text-ifosup-gray-500">
                                {{ borrower.phone ?? '-' }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <ul
                                v-if="borrower.loans.length > 0"
                                class="list-disc space-y-0.5 pl-4 text-xs"
                            >
                                <li
                                    v-for="loan in borrower.loans"
                                    :key="loan.id"
                                >
                                    <span class="font-mono font-semibold">
                                        {{ loan.equipment.inventory_code }}
                                    </span>
                                    ({{
                                        statusLabels[loan.status] ??
                                        loan.status
                                    }})
                                </li>
                            </ul>
                            <span v-else class="text-xs text-ifosup-gray-500">
                                Aucun prêt
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <button
                                type="button"
                                class="rounded-full border border-ifosup-red/40 bg-ifosup-pink/20 px-3.5 py-1.5 text-xs font-semibold text-ifosup-red-dark transition hover:bg-ifosup-pink/40"
                                @click="
                                    deleteBorrower(borrower.id, borrower.name)
                                "
                            >
                                Supprimer
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
