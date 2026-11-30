<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

interface SheetInspection {
    condition: string;
    accessories: string | null;
    notes: string | null;
    photo_url: string | null;
    borrower_signed: boolean;
    manager_signed: boolean;
    recorded_by: string;
    recorded_at: string | null;
}

interface LoanSheet {
    id: number;
    reference: string;
    status: string;
    purpose: string | null;
    requested_at: string;
    handed_over_at: string | null;
    due_at: string;
    returned_at: string | null;
    borrower: {
        name: string;
        email: string;
        phone: string | null;
        borrower_type: string | null;
        section_or_service: string | null;
    };
    equipment: {
        inventory_code: string;
        name: string;
        category_name: string;
        location: string;
    };
    departure: SheetInspection | null;
    return: SheetInspection | null;
}

defineProps<{
    loan: LoanSheet;
}>();

const conditionLabels: Record<string, string> = {
    good: 'Bon',
    worn: 'Usé',
    damaged: 'Abîmé',
};

function printSheet(): void {
    window.print();
}
</script>

<template>
    <Head :title="`Fiche de prêt ${loan.reference}`" />

    <div class="mx-auto max-w-4xl space-y-6 p-6 print:max-w-none print:p-0">
        <!-- Barre d'actions masquée à l'impression -->
        <div
            class="flex items-center justify-between border-b pb-4 print:hidden"
        >
            <Link href="/manager/loans" class="text-sm underline"
                >← Toutes les fiches</Link
            >
            <button
                type="button"
                class="rounded bg-black px-4 py-2 text-sm text-white"
                @click="printSheet"
            >
                Imprimer la fiche
            </button>
        </div>

        <!-- En-tête officiel de la fiche -->
        <div
            class="flex items-start justify-between border-b-2 border-black pb-4"
        >
            <div>
                <h1 class="text-2xl font-bold uppercase">
                    Fiche de prêt — La Réserve
                </h1>
                <p class="text-sm text-gray-600">
                    Matériel pédagogique · Local {{ loan.equipment.location }}
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500 uppercase">N° de fiche</p>
                <p class="font-mono text-xl font-bold">{{ loan.reference }}</p>
            </div>
        </div>

        <!-- Emprunteur & Matériel -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <section class="rounded border p-4 text-sm">
                <h2 class="mb-2 font-semibold uppercase">Emprunteur</h2>
                <p><strong>Nom :</strong> {{ loan.borrower.name }}</p>
                <p>
                    <strong>Section / Service :</strong>
                    {{ loan.borrower.section_or_service ?? '-' }}
                </p>
                <p><strong>E-mail :</strong> {{ loan.borrower.email }}</p>
                <p>
                    <strong>Téléphone :</strong>
                    {{ loan.borrower.phone ?? '-' }}
                </p>
            </section>

            <section class="rounded border p-4 text-sm">
                <h2 class="mb-2 font-semibold uppercase">Appareil & Dates</h2>
                <p>
                    <strong>Code :</strong>
                    {{ loan.equipment.inventory_code }} ({{
                        loan.equipment.category_name
                    }})
                </p>
                <p><strong>Désignation :</strong> {{ loan.equipment.name }}</p>
                <p><strong>Motif :</strong> {{ loan.purpose ?? '-' }}</p>
                <p>
                    <strong>Remis le :</strong>
                    {{ loan.handed_over_at ?? 'En attente' }}
                </p>
                <p><strong>Retour prévu :</strong> {{ loan.due_at }}</p>
                <p>
                    <strong>Rendu le :</strong>
                    {{ loan.returned_at ?? 'Non rendu' }}
                </p>
            </section>
        </div>

        <!-- Comparaison des deux constats -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Constat de départ -->
            <section class="space-y-2 rounded border p-4 text-sm">
                <h2 class="border-b pb-1 font-semibold uppercase">
                    Constat de départ
                </h2>
                <template v-if="loan.departure">
                    <p>
                        <strong>Date :</strong> {{ loan.departure.recorded_at }}
                    </p>
                    <p>
                        <strong>État :</strong>
                        {{
                            conditionLabels[loan.departure.condition] ??
                            loan.departure.condition
                        }}
                    </p>
                    <p>
                        <strong>Accessoires :</strong>
                        {{ loan.departure.accessories ?? '-' }}
                    </p>
                    <p>
                        <strong>Remarques :</strong>
                        {{ loan.departure.notes ?? 'Aucune' }}
                    </p>
                    <img
                        v-if="loan.departure.photo_url"
                        :src="loan.departure.photo_url"
                        alt="Photo constat de départ"
                        class="mt-2 max-h-48 rounded border object-cover"
                    />
                    <div class="mt-3 border-t pt-2 text-xs">
                        <p>
                            Signature emprunteur :
                            {{
                                loan.departure.borrower_signed
                                    ? 'Validée'
                                    : 'Manquante'
                            }}
                        </p>
                        <p>
                            Signature responsable ({{
                                loan.departure.recorded_by
                            }}) :
                            {{
                                loan.departure.manager_signed
                                    ? 'Validée'
                                    : 'Manquante'
                            }}
                        </p>
                    </div>
                </template>
                <p v-else class="text-gray-500">
                    Constat de départ non encore effectué.
                </p>
            </section>

            <!-- Constat de retour -->
            <section class="space-y-2 rounded border p-4 text-sm">
                <h2 class="border-b pb-1 font-semibold uppercase">
                    Constat de retour
                </h2>
                <template v-if="loan.return">
                    <p><strong>Date :</strong> {{ loan.return.recorded_at }}</p>
                    <p>
                        <strong>État :</strong>
                        {{
                            conditionLabels[loan.return.condition] ??
                            loan.return.condition
                        }}
                    </p>
                    <p>
                        <strong>Accessoires :</strong>
                        {{ loan.return.accessories ?? '-' }}
                    </p>
                    <p>
                        <strong>Remarques :</strong>
                        {{ loan.return.notes ?? 'Aucune' }}
                    </p>
                    <img
                        v-if="loan.return.photo_url"
                        :src="loan.return.photo_url"
                        alt="Photo constat de retour"
                        class="mt-2 max-h-48 rounded border object-cover"
                    />
                    <div class="mt-3 border-t pt-2 text-xs">
                        <p>
                            Signature emprunteur :
                            {{
                                loan.return.borrower_signed
                                    ? 'Validée'
                                    : 'Manquante'
                            }}
                        </p>
                        <p>
                            Signature responsable ({{
                                loan.return.recorded_by
                            }}) :
                            {{
                                loan.return.manager_signed
                                    ? 'Validée'
                                    : 'Manquante'
                            }}
                        </p>
                    </div>
                </template>
                <p v-else class="text-gray-500">
                    Matériel non encore restitué.
                </p>
            </section>
        </div>
    </div>
</template>
