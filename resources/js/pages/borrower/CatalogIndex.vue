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

    window.scrollTo({ top: 0, behavior: 'smooth' });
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

    <div class="w-full space-y-8 p-6 text-ifosup-gray-700">
        <!-- En-tête -->
        <div
            class="flex flex-wrap items-center justify-between gap-4 border-b border-ifosup-gray-200 pb-5"
        >
            <div>
                <h1
                    class="font-heading text-2xl font-bold text-ifosup-navy md:text-3xl"
                >
                    Catalogue du
                    <span class="text-ifosup-turquoise-dark">matériel</span>
                </h1>
                <p class="mt-1 text-sm text-ifosup-gray-500">
                    Sélectionnez un appareil disponible aujourd'hui pour envoyer
                    votre demande.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <Link
                    href="/borrower/loans"
                    class="rounded-full bg-ifosup-navy px-4 py-2 text-sm font-semibold text-white transition hover:bg-ifosup-navy/90"
                >
                    Mes prêts →
                </Link>
                <Link
                    href="/"
                    class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-semibold text-ifosup-navy transition hover:border-ifosup-turquoise hover:bg-ifosup-gray-50"
                >
                    ← Retour au site web
                </Link>
            </div>
        </div>

        <!-- Filtre catégorie -->
        <div class="flex items-center gap-3">
            <select
                v-model="categoryFilter"
                class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-medium text-ifosup-navy focus:border-ifosup-turquoise focus:outline-none"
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
            class="space-y-4 rounded-3xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-turquoise bg-ifosup-gray-50 p-6 shadow-xs"
            @submit.prevent="submit"
        >
            <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                Demander {{ selectedItem.inventory_code }} —
                {{ selectedItem.name }}
            </h2>

            <p
                v-if="form.errors.equipment_id"
                class="rounded-xl border border-ifosup-red/40 bg-ifosup-pink/30 p-3 text-sm font-medium text-ifosup-red-dark"
            >
                {{ form.errors.equipment_id }}
            </p>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        Date de retour prévue
                    </label>
                    <input
                        v-model="form.due_at"
                        type="date"
                        class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                        required
                    />
                    <p
                        v-if="form.errors.due_at"
                        class="mt-1 text-sm text-ifosup-red-dark"
                    >
                        {{ form.errors.due_at }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-ifosup-navy">
                        Motif / Projet
                    </label>
                    <input
                        v-model="form.purpose"
                        type="text"
                        placeholder="Ex: Tournage projet vidéo"
                        class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                        required
                    />
                    <p
                        v-if="form.errors.purpose"
                        class="mt-1 text-sm text-ifosup-red-dark"
                    >
                        {{ form.errors.purpose }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-1">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-full bg-ifosup-navy px-5 py-2 text-sm font-semibold text-white transition hover:bg-ifosup-navy/90 disabled:opacity-50"
                >
                    Envoyer la demande
                </button>
                <button
                    type="button"
                    class="rounded-full border border-ifosup-gray-200 bg-white px-5 py-2 text-sm font-semibold text-ifosup-navy transition hover:bg-ifosup-gray-50"
                    @click="selectedItem = null"
                >
                    Annuler
                </button>
            </div>
        </form>

        <!-- Liste des appareils -->
        <div
            class="overflow-x-auto rounded-2xl border border-ifosup-gray-200 bg-white shadow-xs"
        >
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-ifosup-navy text-white">
                        <th class="px-4 py-3 font-heading font-bold">Code</th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Catégorie
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Désignation
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Disponibilité
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ifosup-gray-200">
                    <tr v-for="item in equipment" :key="item.id">
                        <td
                            class="px-4 py-3 font-mono font-bold text-ifosup-navy"
                        >
                            {{ item.inventory_code }}
                        </td>
                        <td class="px-4 py-3">{{ item.category.name }}</td>
                        <td class="px-4 py-3 font-medium text-ifosup-navy">
                            {{ item.name }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                v-if="
                                    item.condition === 'out_of_service' ||
                                    item.condition === 'damaged'
                                "
                                class="rounded-full bg-ifosup-pink/40 px-3 py-1 text-xs font-semibold text-ifosup-red-dark"
                            >
                                Hors service / Abîmé
                            </span>
                            <span
                                v-else-if="item.open_loan"
                                class="rounded-full bg-ifosup-yellow/25 px-3 py-1 text-xs font-semibold text-ifosup-navy"
                            >
                                Déjà prêté (retour le
                                {{ item.open_loan.due_at.slice(0, 10) }})
                            </span>
                            <span
                                v-else
                                class="rounded-full bg-ifosup-turquoise/25 px-3 py-1 text-xs font-semibold text-ifosup-turquoise-dark"
                            >
                                Disponible aujourd'hui
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <button
                                v-if="
                                    item.condition !== 'out_of_service' &&
                                    item.condition !== 'damaged'
                                "
                                type="button"
                                class="rounded-full bg-ifosup-turquoise px-4 py-1.5 text-xs font-bold text-ifosup-navy transition hover:brightness-95"
                                @click="selectForLoan(item)"
                            >
                                Demander
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
