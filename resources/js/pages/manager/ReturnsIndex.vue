<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Inspection {
    id: number;
    type: string;
    condition: string;
    accessories: string | null;
    notes: string | null;
    photo_path: string | null;
}

interface ActiveLoan {
    id: number;
    reference: string;
    due_at: string;
    handed_over_at: string | null;
    equipment: {
        inventory_code: string;
        name: string;
        category: { name: string };
    };
    user: {
        name: string;
        email: string;
    };
    inspections: Inspection[];
}

defineProps<{
    activeLoans: ActiveLoan[];
}>();

const conditionLabels: Record<string, string> = {
    good: 'Bon',
    worn: 'Usé',
    damaged: 'Abîmé (passage automatique hors service)',
};

const selectedLoan = ref<ActiveLoan | null>(null);

const departureInspection = computed<Inspection | undefined>(() =>
    selectedLoan.value?.inspections.find((insp) => insp.type === 'departure'),
);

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

function openReturn(loan: ActiveLoan): void {
    selectedLoan.value = loan;
    form.reset();
    form.clearErrors();
    const dep = loan.inspections.find((insp) => insp.type === 'departure');
    form.accessories = dep?.accessories ?? '';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function onPhotoChange(event: Event): void {
    const target = event.target as HTMLInputElement;
    form.photo = target.files?.[0] ?? null;
}

function submit(): void {
    if (!selectedLoan.value) {
        return;
    }

    form.post(`/manager/returns/${selectedLoan.value.id}`, {
        forceFormData: true,
        onSuccess: () => {
            selectedLoan.value = null;
            form.reset();
        },
    });
}
</script>

<template>
    <Head title="Retours et constats — La Réserve" />

    <div class="w-full space-y-8 p-6 text-ifosup-gray-700">
        <!-- En-tête -->
        <div
            class="flex flex-wrap items-center justify-between gap-4 border-b border-ifosup-gray-200 pb-5"
        >
            <div>
                <h1
                    class="font-heading text-2xl font-bold text-ifosup-navy md:text-3xl"
                >
                    Retours et
                    <span class="text-ifosup-turquoise-dark">constats</span>
                </h1>
                <p class="mt-1 text-sm text-ifosup-gray-500">
                    Comparez l'état de l'appareil au constat de départ avant de
                    clôturer le prêt au local A.04.
                </p>
            </div>

            <Link
                href="/manager/dashboard"
                class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-semibold text-ifosup-navy transition hover:border-ifosup-turquoise hover:bg-ifosup-gray-50"
            >
                ← Retour au tableau de bord
            </Link>
        </div>

        <!-- Comparaison côte à côte Départ / Retour -->
        <div
            v-if="selectedLoan"
            class="grid grid-cols-1 gap-6 rounded-3xl bg-ifosup-gray-50 p-6 md:grid-cols-2"
        >
            <!-- Colonne gauche : Constat de départ -->
            <div
                class="space-y-4 rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-navy bg-white p-6 shadow-xs"
            >
                <div>
                    <span
                        class="rounded-full bg-ifosup-gray-50 px-3 py-1 font-mono text-xs font-bold text-ifosup-navy"
                    >
                        Fiche {{ selectedLoan.reference }}
                    </span>
                    <h2
                        class="mt-2 font-heading text-lg font-bold text-ifosup-navy"
                    >
                        Constat de départ —
                        {{ selectedLoan.equipment.inventory_code }}
                    </h2>
                    <p class="text-xs text-ifosup-gray-500">
                        {{ selectedLoan.equipment.name }} ({{
                            selectedLoan.equipment.category.name
                        }})
                    </p>
                </div>

                <div
                    v-if="departureInspection"
                    class="space-y-3 border-t border-ifosup-gray-200 pt-4 text-sm"
                >
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >État au départ :</strong
                        >
                        {{
                            conditionLabels[departureInspection.condition] ??
                            departureInspection.condition
                        }}
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Accessoires remis :</strong
                        >
                        {{ departureInspection.accessories ?? 'Non précisé' }}
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Observations :</strong
                        >
                        {{ departureInspection.notes ?? 'RAS' }}
                    </p>
                    <div v-if="departureInspection.photo_path" class="pt-1">
                        <p class="font-semibold text-ifosup-navy">
                            Photo de départ :
                        </p>
                        <img
                            :src="`/storage/${departureInspection.photo_path}`"
                            alt="Photo du constat de départ"
                            class="mt-2 max-h-60 w-full rounded-xl border border-ifosup-gray-200 object-cover"
                        />
                    </div>
                </div>
                <p
                    v-else
                    class="rounded-xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-4 text-sm text-ifosup-gray-500"
                >
                    Aucun constat de départ enregistré pour ce prêt.
                </p>
            </div>

            <!-- Colonne droite : Formulaire Constat de retour -->
            <form
                class="space-y-4 rounded-2xl border border-t-4 border-ifosup-gray-200 bg-white p-6 shadow-xs"
                :class="
                    form.condition === 'damaged'
                        ? 'border-t-ifosup-red'
                        : 'border-t-ifosup-turquoise'
                "
                @submit.prevent="submit"
            >
                <div>
                    <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                        Constat de retour ({{ selectedLoan.user.name }})
                    </h2>
                    <p class="text-xs text-ifosup-gray-500">
                        Retour prévu le {{ selectedLoan.due_at.slice(0, 10) }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        État au retour
                    </label>
                    <select
                        v-model="form.condition"
                        class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    >
                        <option
                            v-for="(label, key) in conditionLabels"
                            :key="key"
                            :value="key"
                        >
                            {{ label }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        Accessoires rendus
                    </label>
                    <input
                        v-model="form.accessories"
                        type="text"
                        placeholder="Ex: 1 batterie (1 manquante), chargeur..."
                        class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        Observations (rayures, pièces manquantes...)
                    </label>
                    <input
                        v-model="form.notes"
                        type="text"
                        placeholder="Ex: Écran rayé + batterie manquante"
                        class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        Photo de retour (obligatoire)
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

                <div
                    class="space-y-3 rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-4"
                >
                    <p class="text-xs font-bold text-ifosup-navy uppercase">
                        Double signature du retour
                    </p>

                    <div>
                        <label
                            class="flex cursor-pointer items-center gap-2.5 text-sm text-ifosup-gray-700"
                        >
                            <input
                                v-model="form.borrower_signed"
                                type="checkbox"
                                class="h-4 w-4 rounded accent-ifosup-navy"
                                required
                            />
                            <span>
                                Signature de l'emprunteur ({{
                                    selectedLoan.user.name
                                }})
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
                                required
                            />
                            <span>Signature du responsable matériel</span>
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
                        Clôturer le prêt
                    </button>
                    <button
                        type="button"
                        class="rounded-full border border-ifosup-gray-200 bg-white px-5 py-2 text-sm font-semibold text-ifosup-navy transition hover:bg-ifosup-gray-50"
                        @click="selectedLoan = null"
                    >
                        Annuler
                    </button>
                </div>
            </form>
        </div>

        <!-- Liste des prêts actifs -->
        <p
            v-if="activeLoans.length === 0"
            class="rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-5 text-sm text-ifosup-gray-500"
        >
            Aucun prêt actif à reprendre.
        </p>

        <div
            v-else
            class="overflow-x-auto rounded-2xl border border-ifosup-gray-200 bg-white shadow-xs"
        >
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-ifosup-navy text-white">
                        <th class="px-4 py-3 font-heading font-bold">Réf.</th>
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
                    <tr v-for="loan in activeLoans" :key="loan.id">
                        <td
                            class="px-4 py-3 font-mono text-xs font-bold text-ifosup-navy"
                        >
                            {{ loan.reference }}
                        </td>
                        <td class="px-4 py-3 font-medium text-ifosup-navy">
                            {{ loan.user.name }}
                        </td>
                        <td
                            class="px-4 py-3 font-mono font-semibold text-ifosup-navy"
                        >
                            {{ loan.equipment.inventory_code }} —
                            {{ loan.equipment.name }}
                        </td>
                        <td class="px-4 py-3">
                            {{ loan.due_at.slice(0, 10) }}
                        </td>
                        <td class="px-4 py-3">
                            <button
                                type="button"
                                class="rounded-full bg-ifosup-turquoise px-4 py-1.5 text-xs font-bold text-ifosup-navy transition hover:brightness-95"
                                @click="openReturn(loan)"
                            >
                                Reprendre / Constat retour
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
