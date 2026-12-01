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
    category_id: number;
    name: string;
    condition: string;
    location: string;
    default_accessories: string | null;
    notes: string | null;
    category: Category;
    open_loan: { id: number; user: { name: string } } | null;
}

const props = defineProps<{
    equipment: EquipmentItem[];
    categories: Category[];
    filters: { category_id: number | string; condition: string };
}>();

const conditionLabels: Record<string, string> = {
    good: 'Bon',
    worn: 'Usé',
    damaged: 'Abîmé',
    out_of_service: 'Hors service',
};

const categoryFilter = ref<string | number>(props.filters.category_id);
const conditionFilter = ref<string>(props.filters.condition);
const editingId = ref<number | null>(null);

const form = useForm({
    inventory_code: '',
    category_id: props.categories[0]?.id ?? '',
    name: '',
    condition: 'good',
    location: 'A.04',
    default_accessories: '',
    notes: '',
});

function applyFilters(): void {
    router.get(
        '/manager/equipment',
        {
            category_id: categoryFilter.value || undefined,
            condition: conditionFilter.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}

function startEdit(item: EquipmentItem): void {
    editingId.value = item.id;
    form.clearErrors();
    form.inventory_code = item.inventory_code;
    form.category_id = item.category_id;
    form.name = item.name;
    form.condition = item.condition;
    form.location = item.location;
    form.default_accessories = item.default_accessories ?? '';
    form.notes = item.notes ?? '';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm(): void {
    editingId.value = null;
    form.reset();
}

function submit(): void {
    if (editingId.value !== null) {
        form.put(`/manager/equipment/${editingId.value}`, {
            onSuccess: () => resetForm(),
        });
    } else {
        form.post('/manager/equipment', {
            onSuccess: () => resetForm(),
        });
    }
}

function markOutOfService(item: EquipmentItem): void {
    router.put(`/manager/equipment/${item.id}`, {
        inventory_code: item.inventory_code,
        category_id: item.category_id,
        name: item.name,
        condition: 'out_of_service',
        location: item.location,
        default_accessories: item.default_accessories,
        notes: item.notes,
    });
}
</script>

<template>
    <Head title="Inventaire de la réserve" />

    <div class="w-full space-y-8 p-6 text-ifosup-gray-700">
        <!-- En-tête -->
        <div
            class="flex flex-wrap items-center justify-between gap-4 border-b border-ifosup-gray-200 pb-5"
        >
            <div>
                <h1
                    class="font-heading text-2xl font-bold text-ifosup-navy md:text-3xl"
                >
                    Inventaire de
                    <span class="text-ifosup-turquoise-dark">la réserve</span>
                </h1>
                <p class="mt-1 text-sm text-ifosup-gray-500">
                    Ajouter, modifier ou mettre hors service le matériel du
                    local A.04.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="/manager/equipment/export"
                    class="rounded-full bg-ifosup-turquoise px-4 py-2 text-sm font-semibold text-ifosup-navy transition hover:brightness-95"
                >
                    Exporter en CSV
                </a>

                <Link
                    href="/manager/dashboard"
                    class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-semibold text-ifosup-navy transition hover:border-ifosup-turquoise hover:bg-ifosup-gray-50"
                >
                    ← Retour au tableau de bord
                </Link>
            </div>
        </div>

        <!-- Formulaire Ajout / Modification -->
        <form
            class="grid grid-cols-1 gap-4 rounded-3xl border border-t-4 border-ifosup-gray-200 p-6 shadow-xs md:grid-cols-3"
            :class="
                editingId
                    ? 'border-t-ifosup-yellow bg-ifosup-yellow/10'
                    : 'border-t-ifosup-turquoise bg-ifosup-gray-50'
            "
            @submit.prevent="submit"
        >
            <div class="md:col-span-3">
                <h2 class="font-heading text-lg font-bold text-ifosup-navy">
                    {{
                        editingId
                            ? `Modification de l'appareil ${form.inventory_code}`
                            : 'Ajouter un nouvel appareil'
                    }}
                </h2>
            </div>

            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    N° inventaire
                </label>
                <input
                    v-model="form.inventory_code"
                    type="text"
                    placeholder="Ex: CAM-06"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    required
                />
                <p
                    v-if="form.errors.inventory_code"
                    class="mt-1 text-sm text-ifosup-red-dark"
                >
                    {{ form.errors.inventory_code }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    Catégorie
                </label>
                <select
                    v-model="form.category_id"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    required
                >
                    <option
                        v-for="cat in categories"
                        :key="cat.id"
                        :value="cat.id"
                    >
                        {{ cat.name }}
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    Désignation
                </label>
                <input
                    v-model="form.name"
                    type="text"
                    placeholder="Ex: Sony HDR-CX405"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    required
                />
            </div>

            <div>
                <label class="block text-sm font-semibold text-ifosup-navy">
                    État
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
                    Local
                </label>
                <input
                    v-model="form.location"
                    type="text"
                    class="mt-1 w-full rounded-xl border border-ifosup-gray-200 bg-white p-2.5 text-sm focus:border-ifosup-turquoise focus:outline-none"
                    required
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

            <div class="flex flex-wrap gap-3 pt-1 md:col-span-3">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-full bg-ifosup-navy px-5 py-2 text-sm font-semibold text-white transition hover:bg-ifosup-navy/90 disabled:opacity-50"
                >
                    {{
                        editingId
                            ? 'Enregistrer la modification'
                            : 'Ajouter un appareil'
                    }}
                </button>
                <button
                    v-if="editingId"
                    type="button"
                    class="rounded-full border border-ifosup-gray-200 bg-white px-5 py-2 text-sm font-semibold text-ifosup-navy transition hover:bg-ifosup-gray-50"
                    @click="resetForm"
                >
                    Annuler
                </button>
            </div>
        </form>

        <!-- Filtres -->
        <div class="flex flex-wrap items-center gap-3">
            <select
                v-model="categoryFilter"
                class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-medium text-ifosup-navy focus:border-ifosup-turquoise focus:outline-none"
                @change="applyFilters"
            >
                <option value="">Toutes les catégories</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                </option>
            </select>

            <select
                v-model="conditionFilter"
                class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-medium text-ifosup-navy focus:border-ifosup-turquoise focus:outline-none"
                @change="applyFilters"
            >
                <option value="">Tous les états</option>
                <option
                    v-for="(label, key) in conditionLabels"
                    :key="key"
                    :value="key"
                >
                    {{ label }}
                </option>
            </select>
        </div>

        <!-- Tableau inventaire -->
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
                        <th class="px-4 py-3 font-heading font-bold">État</th>
                        <th class="px-4 py-3 font-heading font-bold">Local</th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Statut prêt
                        </th>
                        <th class="px-4 py-3 font-heading font-bold">
                            Actions
                        </th>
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
                            {{
                                conditionLabels[item.condition] ??
                                item.condition
                            }}
                        </td>
                        <td class="px-4 py-3">{{ item.location }}</td>
                        <td class="px-4 py-3">
                            <span
                                v-if="item.open_loan"
                                class="rounded-full bg-ifosup-yellow/25 px-3 py-1 text-xs font-semibold text-ifosup-navy"
                            >
                                Prêté à {{ item.open_loan.user.name }}
                            </span>
                            <span
                                v-else-if="
                                    item.condition === 'out_of_service' ||
                                    item.condition === 'damaged'
                                "
                                class="rounded-full bg-ifosup-pink/40 px-3 py-1 text-xs font-semibold text-ifosup-red-dark"
                            >
                                Indisponible
                            </span>
                            <span
                                v-else
                                class="rounded-full bg-ifosup-turquoise/25 px-3 py-1 text-xs font-semibold text-ifosup-turquoise-dark"
                            >
                                Disponible
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <button
                                    type="button"
                                    class="font-semibold text-ifosup-turquoise-dark hover:text-ifosup-navy hover:underline"
                                    @click="startEdit(item)"
                                >
                                    Modifier
                                </button>
                                <button
                                    v-if="item.condition !== 'out_of_service'"
                                    type="button"
                                    class="font-semibold text-ifosup-red-dark hover:underline"
                                    @click="markOutOfService(item)"
                                >
                                    Hors service
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
