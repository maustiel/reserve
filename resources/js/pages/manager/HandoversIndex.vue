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

    <div class="w-full space-y-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold">
                Remises en attente (constat de départ)
            </h1>

            <Link
                href="/manager/dashboard"
                class="rounded border px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100"
            >
                ← Retour au tableau de bord
            </Link>
        </div>
        <!-- Formulaire de constat de départ -->
        <form
            v-if="activeLoan"
            class="space-y-4 rounded border p-4"
            @submit.prevent="submit"
        >
            <h2 class="text-lg font-semibold">
                Remettre {{ activeLoan.equipment_code }} ({{
                    activeLoan.equipment_name
                }}) à {{ activeLoan.borrower_name }}
            </h2>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium"
                        >État au départ</label
                    >
                    <select
                        v-model="form.condition"
                        class="mt-1 w-full rounded border p-2"
                    >
                        <option value="good">Bon</option>
                        <option value="worn">Usé</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium"
                        >Photo de départ (obligatoire)</label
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

                <div>
                    <label class="block text-sm font-medium"
                        >Accessoires remis</label
                    >
                    <input
                        v-model="form.accessories"
                        type="text"
                        placeholder="Ex: 2 batteries, chargeur, carte SD 32 Go"
                        class="mt-1 w-full rounded border p-2"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium">Remarques</label>
                    <input
                        v-model="form.notes"
                        type="text"
                        class="mt-1 w-full rounded border p-2"
                    />
                </div>
            </div>

            <div class="space-y-2">
                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.borrower_signed" type="checkbox" />
                    L'emprunteur ({{ activeLoan.borrower_name }}) a validé le
                    constat de départ
                </label>
                <p
                    v-if="form.errors.borrower_signed"
                    class="text-sm text-red-600"
                >
                    {{ form.errors.borrower_signed }}
                </p>

                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.manager_signed" type="checkbox" />
                    Le responsable valide la remise du matériel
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
                    Confirmer la remise
                </button>
                <button
                    type="button"
                    class="rounded border px-4 py-2"
                    @click="activeLoan = null"
                >
                    Annuler
                </button>
            </div>
        </form>

        <!-- Liste des demandes en attente -->
        <p v-if="pendingLoans.length === 0" class="text-gray-600">
            Aucune demande en attente de remise.
        </p>

        <table v-else class="w-full border-collapse border text-left text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Fiche</th>
                    <th class="border p-2">Emprunteur</th>
                    <th class="border p-2">Appareil</th>
                    <th class="border p-2">Retour prévu</th>
                    <th class="border p-2">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="loan in pendingLoans" :key="loan.id">
                    <td class="border p-2 font-mono">{{ loan.reference }}</td>
                    <td class="border p-2">
                        {{ loan.borrower_name }} ({{ loan.borrower_section }})
                    </td>
                    <td class="border p-2 font-mono font-semibold">
                        {{ loan.equipment_code }} — {{ loan.equipment_name }}
                    </td>
                    <td class="border p-2">{{ loan.due_at }}</td>
                    <td class="border p-2">
                        <button
                            type="button"
                            class="rounded border px-3 py-1 hover:bg-gray-100"
                            @click="openHandover(loan)"
                        >
                            Remettre & Constat
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
