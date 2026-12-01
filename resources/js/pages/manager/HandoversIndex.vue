<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

interface PendingLoan {
    id: number;
    reference: string;
    purpose: string | null;
    due_at: string;
    borrower_name: string;
    borrower_section: string;
    equipment_code: string;
    equipment_name: string;
    equipment_condition: string;
    default_accessories: string;
}

defineProps<{
    pendingLoans: PendingLoan[];
}>();

const activeLoan = ref<PendingLoan | null>(null);

const form = useForm<{
    condition: string;
    accessories: string;
    notes: string;
    photo: File | null;
    borrower_signed: boolean;
    manager_signed: boolean;
}>({
    condition: 'good',
    accessories: '',
    notes: '',
    photo: null,
    borrower_signed: false,
    manager_signed: false,
});

function openHandover(loan: PendingLoan): void {
    activeLoan.value = loan;
    form.condition = loan.equipment_condition === 'worn' ? 'worn' : 'good';
    form.accessories = loan.default_accessories;
    form.notes = '';
    form.photo = null;
    form.borrower_signed = false;
    form.manager_signed = false;
    form.clearErrors();

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function onPhotoChange(event: Event): void {
    const target = event.target as HTMLInputElement;
    form.photo = target.files?.[0] ?? null;
}

function submit(): void {
    if (activeLoan.value === null) {
        return;
    }

    form.post(`/manager/handovers/${activeLoan.value.id}`, {
        forceFormData: true,
        onSuccess: () => {
            activeLoan.value = null;
            form.reset();
        },
    });
}
</script>

<template>
    <Head title="Remises en attente — La Réserve" />

    <div class="w-full space-y-8 p-6 text-ifosup-gray-700">
        <!-- En-tête -->
        <div
            class="flex flex-wrap items-center justify-between gap-4 border-b border-ifosup-gray-200 pb-5"
        >
            <div>
                <h1
                    class="font-heading text-2xl font-bold text-ifosup-navy md:text-3xl"
                >
                    Remises en
                    <span class="text-ifosup-turquoise-dark">attente</span>
                </h1>
                <p class="mt-1 text-sm text-ifosup-gray-500">
                    Constat de départ, photo et double signature avant remise du
                    matériel au local A.04.
                </p>
            </div>

            <Link
                href="/manager/dashboard"
                class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-semibold text-ifosup-navy transition hover:border-ifosup-turquoise hover:bg-ifosup-gray-50"
            >
                ← Retour au tableau de bord
            </Link>
        </div>

        <!-- Formulaire de constat de départ -->
        <form
            v-if="activeLoan"
            class="space-y-5 rounded-3xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-turquoise bg-ifosup-gray-50 p-6 shadow-xs"
            @submit.prevent="submit"
        >
            <div>
                <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                    Remettre {{ activeLoan.equipment_code }} ({{
                        activeLoan.equipment_name
                    }}) à {{ activeLoan.borrower_name }}
                </h2>
                <p class="mt-1 text-xs text-ifosup-gray-500">
                    Fiche {{ activeLoan.reference }} — Retour prévu le
                    {{ activeLoan.due_at }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        État au départ
                    </label>
                    <select
                        v-model="form.condition"
                        class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    >
                        <option value="good">Bon</option>
                        <option value="worn">Usé</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        Photo de départ (obligatoire)
                    </label>
                    <input
                        type="file"
                        accept="image/*"
                        class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-ifosup-turquoise/25 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-ifosup-navy hover:file:bg-ifosup-turquoise/40"
                        required
                        @change="onPhotoChange"
                    />
                    <p
                        v-if="form.errors.photo"
                        class="mt-1 text-sm text-ifosup-red-dark"
                    >
                        {{ form.errors.photo }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        Accessoires remis
                    </label>
                    <input
                        v-model="form.accessories"
                        type="text"
                        placeholder="Ex: 2 batteries, chargeur, carte SD 32 Go"
                        class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        Remarques
                    </label>
                    <input
                        v-model="form.notes"
                        type="text"
                        class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    />
                </div>
            </div>

            <div
                class="space-y-3 rounded-2xl border border-ifosup-gray-200 bg-white p-4"
            >
                <p class="text-xs font-bold text-ifosup-navy uppercase">
                    Double signature du constat
                </p>

                <div>
                    <label
                        class="flex cursor-pointer items-center gap-2.5 text-sm text-ifosup-gray-700"
                    >
                        <input
                            v-model="form.borrower_signed"
                            type="checkbox"
                            class="h-4 w-4 rounded accent-ifosup-navy"
                        />
                        <span>
                            L'emprunteur ({{ activeLoan.borrower_name }}) a
                            validé le constat de départ
                        </span>
                    </label>
                    <p
                        v-if="form.errors.borrower_signed"
                        class="mt-1 text-sm text-ifosup-red-dark"
                    >
                        {{ form.errors.borrower_signed }}
                    </p>
                </div>

                <div>
                    <label
                        class="flex cursor-pointer items-center gap-2.5 text-sm text-ifosup-gray-700"
                    >
                        <input
                            v-model="form.manager_signed"
                            type="checkbox"
                            class="h-4 w-4 rounded accent-ifosup-navy"
                        />
                        <span>Le responsable valide la remise du matériel</span>
                    </label>
                    <p
                        v-if="form.errors.manager_signed"
                        class="mt-1 text-sm text-ifosup-red-dark"
                    >
                        {{ form.errors.manager_signed }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-1">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-full bg-ifosup-navy px-5 py-2 text-sm font-semibold text-white transition hover:bg-ifosup-navy/90 disabled:opacity-50"
                >
                    Confirmer la remise
                </button>
                <button
                    type="button"
                    class="rounded-full border border-ifosup-gray-200 bg-white px-5 py-2 text-sm font-semibold text-ifosup-navy transition hover:bg-ifosup-gray-50"
                    @click="activeLoan = null"
                >
                    Annuler
                </button>
            </div>
        </form>

        <!-- Liste des demandes en attente -->
        <p
            v-if="pendingLoans.length === 0"
            class="rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-5 text-sm text-ifosup-gray-500"
        >
            Aucune demande en attente de remise.
        </p>

        <div
            v-else
            class="overflow-x-auto rounded-2xl border border-ifosup-gray-200 bg-white shadow-xs"
        >
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-ifosup-navy text-white">
                        <th class="px-4 py-3 font-heading font-bold">Fiche</th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Emprunteur
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Appareil
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Retour prévu
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ifosup-gray-200">
                    <tr v-for="loan in pendingLoans" :key="loan.id">
                        <td
                            class="px-4 py-3 font-mono text-xs font-bold text-ifosup-navy"
                        >
                            {{ loan.reference }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-medium text-ifosup-navy">
                                {{ loan.borrower_name }}
                            </span>
                            <span class="ml-1 text-xs text-ifosup-gray-500">
                                ({{ loan.borrower_section }})
                            </span>
                        </td>
                        <td
                            class="px-4 py-3 font-mono font-semibold text-ifosup-navy"
                        >
                            {{ loan.equipment_code }} —
                            {{ loan.equipment_name }}
                        </td>
                        <td class="px-4 py-3">{{ loan.due_at }}</td>
                        <td class="px-4 py-3">
                            <button
                                type="button"
                                class="rounded-full bg-ifosup-turquoise px-4 py-1.5 text-xs font-bold text-ifosup-navy transition hover:brightness-95"
                                @click="openHandover(loan)"
                            >
                                Remettre & Constat
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
