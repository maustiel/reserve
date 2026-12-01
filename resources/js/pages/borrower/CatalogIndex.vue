<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Category {
    id: number;
    name: string;
}

interface EquipmentItem {
    id: number;
    inventory_code: string;
    name: string;
    condition: string;
    notes: string | null;
    category: Category;
    open_loan: { id: number; status: string; due_at: string } | null;
}

const props = defineProps<{
    equipment: EquipmentItem[];
    categories: Category[];
    filters: { category_id: number | string };
}>();

const categoryFilter = ref<string | number>(props.filters.category_id);
const selectedItem = ref<EquipmentItem | null>(null);

const form = useForm({
    equipment_id: 0,
    due_at: '',
    purpose: '',
});

function applyFilter(): void {
    router.get(
        '/borrower/catalog',
        { category_id: categoryFilter.value || undefined },
        { preserveState: true, replace: true },
    );
}

function selectForLoan(item: EquipmentItem): void {
    selectedItem.value = item;
    form.clearErrors();
    form.equipment_id = item.id;
}

function submit(): void {
    form.post('/borrower/loans', {
        onSuccess: () => {
            selectedItem.value = null;
            form.reset();
        },
    });
}
</script>

<template>
    <Head title="Catalogue de la réserve" />
    <div class="space-y-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold">Catalogue du matériel</h1>

            <div class="flex flex-wrap items-center gap-2">
                <Link
                    href="/borrower/loans"
                    class="rounded bg-black px-3 py-1.5 text-sm font-medium text-white hover:bg-gray-800"
                >
                    Mes prêts →
                </Link>
                <Link
                    href="/"
                    class="rounded border px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100"
                >
                    ← Retour au site web
                </Link>
            </div>
        </div>

        <!-- Filtre catégorie -->
        <div>
            <select
                v-model="categoryFilter"
                class="rounded border p-2"
                @change="applyFilter"
            >
                <option value="">Toutes les catégories</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                </option>
            </select>
        </div>

        <!-- Formulaire de demande pour aujourd'hui -->
        <form
            v-if="selectedItem"
            class="space-y-4 rounded border bg-gray-50 p-4"
            @submit.prevent="submit"
        >
            <h2 class="text-lg font-semibold">
                Demander {{ selectedItem.inventory_code }} —
                {{ selectedItem.name }}
            </h2>

            <p
                v-if="form.errors.equipment_id"
                class="rounded bg-red-100 p-3 text-sm text-red-700"
            >
                {{ form.errors.equipment_id }}
            </p>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium"
                        >Date de retour prévue</label
                    >
                    <input
                        v-model="form.due_at"
                        type="date"
                        class="mt-1 w-full rounded border p-2"
                        required
                    />
                    <p v-if="form.errors.due_at" class="text-sm text-red-600">
                        {{ form.errors.due_at }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium"
                        >Motif / Projet</label
                    >
                    <input
                        v-model="form.purpose"
                        type="text"
                        placeholder="Ex: Tournage projet vidéo"
                        class="mt-1 w-full rounded border p-2"
                        required
                    />
                    <p v-if="form.errors.purpose" class="text-sm text-red-600">
                        {{ form.errors.purpose }}
                    </p>
                </div>
            </div>

            <div class="flex gap-2">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded bg-black px-4 py-2 text-white"
                >
                    Envoyer la demande
                </button>
                <button
                    type="button"
                    class="rounded border px-4 py-2"
                    @click="selectedItem = null"
                >
                    Annuler
                </button>
            </div>
        </form>

        <!-- Liste des appareils -->
        <table class="w-full border-collapse border text-left text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Code</th>
                    <th class="border p-2">Catégorie</th>
                    <th class="border p-2">Désignation</th>
                    <th class="border p-2">Disponibilité</th>
                    <th class="border p-2">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="item in equipment" :key="item.id">
                    <td class="border p-2 font-mono font-semibold">
                        {{ item.inventory_code }}
                    </td>
                    <td class="border p-2">{{ item.category.name }}</td>
                    <td class="border p-2">{{ item.name }}</td>
                    <td class="border p-2">
                        <span
                            v-if="
                                item.condition === 'out_of_service' ||
                                item.condition === 'damaged'
                            "
                            class="text-red-600"
                        >
                            Hors service / Abîmé
                        </span>
                        <span v-else-if="item.open_loan" class="text-amber-700">
                            Déjà prêté (retour prévu le
                            {{ item.open_loan.due_at.slice(0, 10) }})
                        </span>
                        <span v-else class="text-green-700"
                            >Disponible aujourd'hui</span
                        >
                    </td>
                    <td class="border p-2">
                        <button
                            v-if="
                                item.condition !== 'out_of_service' &&
                                item.condition !== 'damaged'
                            "
                            type="button"
                            class="underline"
                            @click="selectForLoan(item)"
                        >
                            Demander
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
