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
    <Head title="Retours et constats" />

    <div class="mx-auto max-w-6xl space-y-6 p-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Retour de matériels</h1>
            <Link
                href="/manager/dashboard"
                class="rounded border px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100"
            >
                ← Retour au tableau de bord
            </Link>
        </div>

        <!-- Comparaison côte à côte Départ / Retour -->
        <div
            v-if="selectedLoan"
            class="grid grid-cols-1 gap-6 rounded border bg-gray-50 p-4 md:grid-cols-2"
        >
            <!-- Colonne gauche : Constat de départ -->
            <div class="space-y-3 rounded border bg-white p-4">
                <h2 class="text-lg font-semibold">
                    Constat de départ —
                    {{ selectedLoan.equipment.inventory_code }}
                </h2>

                <div v-if="departureInspection" class="space-y-2 text-sm">
                    <p>
                        <strong>État au départ :</strong>
                        {{
                            conditionLabels[departureInspection.condition] ??
                            departureInspection.condition
                        }}
                    </p>
                    <p>
                        <strong>Accessoires remis :</strong>
                        {{ departureInspection.accessories ?? 'Non précisé' }}
                    </p>
                    <p>
                        <strong>Observations :</strong>
                        {{ departureInspection.notes ?? 'RAS' }}
                    </p>
                    <div v-if="departureInspection.photo_path">
                        <p class="font-medium">Photo de départ :</p>
                        <img
                            :src="`/storage/${departureInspection.photo_path}`"
                            alt="Photo du constat de départ"
                            class="mt-1 max-h-52 rounded border object-cover"
                        />
                    </div>
                </div>
                <p v-else class="text-sm text-gray-500">
                    Aucun constat de départ enregistré pour ce prêt.
                </p>
            </div>

            <!-- Colonne droite : Formulaire Constat de retour -->
            <form
                class="space-y-4 rounded border bg-white p-4"
                @submit.prevent="submit"
            >
                <h2 class="text-lg font-semibold">
                    Constat de retour ({{ selectedLoan.user.name }})
                </h2>

                <div>
                    <label class="block text-sm font-medium"
                        >État au retour</label
                    >
                    <select
                        v-model="form.condition"
                        class="mt-1 w-full rounded border p-2"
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
                    <label class="block text-sm font-medium"
                        >Accessoires rendus</label
                    >
                    <input
                        v-model="form.accessories"
                        type="text"
                        placeholder="Ex: 1 batterie (1 manquante), chargeur..."
                        class="mt-1 w-full rounded border p-2"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium"
                        >Observations (rayures, pièces manquantes...)</label
                    >
                    <input
                        v-model="form.notes"
                        type="text"
                        placeholder="Ex: Écran rayé + batterie manquante"
                        class="mt-1 w-full rounded border p-2"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium"
                        >Photo de retour (obligatoire)</label
                    >
                    <input
                        type="file"
                        accept="image/*"
                        class="mt-1 w-full rounded border p-2"
                        required
                        @change="onPhotoChange"
                    />
                    <p v-if="form.errors.photo" class="text-sm text-red-600">
                        {{ form.errors.photo }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-sm">
                        <input
                            v-model="form.borrower_signed"
                            type="checkbox"
                            required
                        />
                        Signature de l'emprunteur ({{ selectedLoan.user.name }})
                    </label>
                    <p
                        v-if="form.errors.borrower_signed"
                        class="text-sm text-red-600"
                    >
                        {{ form.errors.borrower_signed }}
                    </p>

                    <label class="flex items-center gap-2 text-sm">
                        <input
                            v-model="form.manager_signed"
                            type="checkbox"
                            required
                        />
                        Signature du responsable matériel
                    </label>
                    <p
                        v-if="form.errors.manager_signed"
                        class="text-sm text-red-600"
                    >
                        {{ form.errors.manager_signed }}
                    </p>
                </div>

                <div class="flex gap-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded bg-black px-4 py-2 text-white"
                    >
                        Clôturer le prêt
                    </button>
                    <button
                        type="button"
                        class="rounded border px-4 py-2"
                        @click="selectedLoan = null"
                    >
                        Annuler
                    </button>
                </div>
            </form>
        </div>

        <!-- Liste des prêts actifs -->
        <p v-if="activeLoans.length === 0" class="text-gray-600">
            Aucun prêt actif à reprendre.
        </p>

        <table v-else class="w-full border-collapse border text-left text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Réf.</th>
                    <th class="border p-2">Emprunteur</th>
                    <th class="border p-2">Appareil</th>
                    <th class="border p-2">Retour prévu</th>
                    <th class="border p-2">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="loan in activeLoans" :key="loan.id">
                    <td class="border p-2 font-mono">{{ loan.reference }}</td>
                    <td class="border p-2">{{ loan.user.name }}</td>
                    <td class="border p-2">
                        {{ loan.equipment.inventory_code }} —
                        {{ loan.equipment.name }}
                    </td>
                    <td class="border p-2">{{ loan.due_at.slice(0, 10) }}</td>
                    <td class="border p-2">
                        <button
                            type="button"
                            class="underline"
                            @click="openReturn(loan)"
                        >
                            Reprendre / Constat retour
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
