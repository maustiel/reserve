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

const props = withDefaults(
    defineProps<{
        loan: LoanSheet; // garde le nom exact de ton interface existante
        backUrl?: string;
    }>(),
    {
        backUrl: '/manager/loans',
    },
);

const conditionLabels: Record<string, string> = {
    good: 'Bon',
    worn: 'Usé',
    damaged: 'Abîmé',
};

const conditionClasses: Record<string, string> = {
    good: 'bg-ifosup-turquoise/25 text-ifosup-turquoise-dark',
    worn: 'bg-ifosup-yellow/25 text-ifosup-navy',
    damaged: 'bg-ifosup-pink/40 text-ifosup-red-dark',
};

function printSheet(): void {
    window.print();
}
</script>

<template>
    <Head :title="`Fiche de prêt ${loan.reference} — La Réserve`" />

    <div
        class="mx-auto w-full max-w-4xl space-y-6 p-6 text-ifosup-gray-700 print:max-w-none print:space-y-4 print:p-0"
    >
        <!-- Barre d'actions masquée à l'impression -->
        <div
            class="flex flex-wrap items-center justify-between gap-4 border-b border-ifosup-gray-200 pb-4 print:hidden"
        >
            <Link
                :href="props.backUrl"
                class="rounded-full border border-ifosup-gray-200 bg-white px-4 py-2 text-sm font-semibold text-ifosup-navy transition hover:border-ifosup-turquoise hover:bg-ifosup-gray-50"
            >
                ← Toutes les fiches
            </Link>

            <button
                type="button"
                class="rounded-full bg-ifosup-navy px-5 py-2 text-sm font-semibold text-white transition hover:bg-ifosup-navy/90"
                @click="printSheet"
            >
                Imprimer la fiche
            </button>
        </div>

        <!-- Fiche officielle -->
        <div
            class="space-y-6 rounded-3xl border border-ifosup-gray-200 bg-white p-6 shadow-xs md:p-8 print:rounded-none print:border-0 print:p-0 print:shadow-none"
        >
            <!-- En-tête officiel de la fiche (filet turquoise conforme à la charte) -->
            <div
                class="flex flex-wrap items-start justify-between gap-6 border-b-4 border-ifosup-turquoise pb-5"
            >
                <div class="space-y-3">
                    <img
                        src="/images/ifosup-logo.svg"
                        alt="IFOSUP Wavre"
                        class="h-8 w-auto"
                    />
                    <div>
                        <h1
                            class="font-heading text-2xl font-bold text-ifosup-navy uppercase"
                        >
                            Fiche de prêt —
                            <span class="text-ifosup-turquoise-dark"
                                >La Réserve</span
                            >
                        </h1>
                        <p class="mt-0.5 text-sm text-ifosup-gray-500">
                            Matériel pédagogique · Local
                            {{ loan.equipment.location }}
                        </p>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 px-4 py-3 text-right print:bg-white"
                >
                    <p
                        class="text-xs font-semibold text-ifosup-gray-500 uppercase"
                    >
                        N° de fiche
                    </p>
                    <p
                        class="mt-0.5 font-mono text-xl font-bold text-ifosup-navy"
                    >
                        {{ loan.reference }}
                    </p>
                </div>
            </div>

            <!-- Emprunteur & Matériel -->
            <div
                class="grid grid-cols-1 gap-5 md:grid-cols-2 print:grid-cols-2"
            >
                <section
                    class="space-y-2 rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-5 text-sm print:break-inside-avoid print:bg-white"
                >
                    <h2
                        class="border-b border-ifosup-gray-200 pb-2 font-heading text-sm font-bold text-ifosup-navy uppercase"
                    >
                        Emprunteur
                    </h2>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Nom :</strong
                        >
                        {{ loan.borrower.name }}
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Section / Service :</strong
                        >
                        {{ loan.borrower.section_or_service ?? '-' }}
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >E-mail :</strong
                        >
                        {{ loan.borrower.email }}
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Téléphone :</strong
                        >
                        {{ loan.borrower.phone ?? '-' }}
                    </p>
                </section>

                <section
                    class="space-y-2 rounded-2xl border border-ifosup-gray-200 bg-ifosup-gray-50 p-5 text-sm print:break-inside-avoid print:bg-white"
                >
                    <h2
                        class="border-b border-ifosup-gray-200 pb-2 font-heading text-sm font-bold text-ifosup-navy uppercase"
                    >
                        Appareil & Dates
                    </h2>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Code :</strong
                        >
                        <span class="font-mono font-semibold text-ifosup-navy">
                            {{ loan.equipment.inventory_code }}
                        </span>
                        ({{ loan.equipment.category_name }})
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Désignation :</strong
                        >
                        {{ loan.equipment.name }}
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Motif :</strong
                        >
                        {{ loan.purpose ?? '-' }}
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Remis le :</strong
                        >
                        {{ loan.handed_over_at ?? 'En attente' }}
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Retour prévu :</strong
                        >
                        {{ loan.due_at }}
                    </p>
                    <p>
                        <strong class="font-semibold text-ifosup-navy"
                            >Rendu le :</strong
                        >
                        {{ loan.returned_at ?? 'Non rendu' }}
                    </p>
                </section>
            </div>

            <!-- Comparaison des deux constats -->
            <div
                class="grid grid-cols-1 gap-5 md:grid-cols-2 print:grid-cols-2"
            >
                <!-- Constat de départ -->
                <section
                    class="space-y-3 rounded-2xl border border-t-4 border-ifosup-gray-200 border-t-ifosup-navy bg-white p-5 text-sm print:break-inside-avoid"
                >
                    <h2
                        class="border-b border-ifosup-gray-200 pb-2 font-heading text-sm font-bold text-ifosup-navy uppercase"
                    >
                        Constat de départ
                    </h2>

                    <template v-if="loan.departure">
                        <p>
                            <strong class="font-semibold text-ifosup-navy"
                                >Date :</strong
                            >
                            {{ loan.departure.recorded_at }}
                        </p>
                        <p class="flex items-center gap-2">
                            <strong class="font-semibold text-ifosup-navy"
                                >État :</strong
                            >
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                :class="
                                    conditionClasses[
                                        loan.departure.condition
                                    ] ??
                                    'bg-ifosup-gray-50 text-ifosup-gray-700'
                                "
                            >
                                {{
                                    conditionLabels[loan.departure.condition] ??
                                    loan.departure.condition
                                }}
                            </span>
                        </p>
                        <p>
                            <strong class="font-semibold text-ifosup-navy"
                                >Accessoires :</strong
                            >
                            {{ loan.departure.accessories ?? '-' }}
                        </p>
                        <p>
                            <strong class="font-semibold text-ifosup-navy"
                                >Remarques :</strong
                            >
                            {{ loan.departure.notes ?? 'Aucune' }}
                        </p>
                        <img
                            v-if="loan.departure.photo_url"
                            :src="loan.departure.photo_url"
                            alt="Photo constat de départ"
                            class="mt-2 max-h-52 w-full rounded-xl border border-ifosup-gray-200 object-cover"
                        />
                        <div
                            class="mt-3 space-y-1 border-t border-ifosup-gray-200 pt-3 text-xs"
                        >
                            <p>
                                <strong class="text-ifosup-navy"
                                    >Signature emprunteur :</strong
                                >
                                <span
                                    class="ml-1 font-semibold"
                                    :class="
                                        loan.departure.borrower_signed
                                            ? 'text-ifosup-turquoise-dark'
                                            : 'text-ifosup-red-dark'
                                    "
                                >
                                    {{
                                        loan.departure.borrower_signed
                                            ? 'Validée'
                                            : 'Manquante'
                                    }}
                                </span>
                            </p>
                            <p>
                                <strong class="text-ifosup-navy"
                                    >Signature responsable ({{
                                        loan.departure.recorded_by
                                    }}) :</strong
                                >
                                <span
                                    class="ml-1 font-semibold"
                                    :class="
                                        loan.departure.manager_signed
                                            ? 'text-ifosup-turquoise-dark'
                                            : 'text-ifosup-red-dark'
                                    "
                                >
                                    {{
                                        loan.departure.manager_signed
                                            ? 'Validée'
                                            : 'Manquante'
                                    }}
                                </span>
                            </p>
                        </div>
                    </template>
                    <p v-else class="text-ifosup-gray-500">
                        Constat de départ non encore effectué.
                    </p>
                </section>

                <!-- Constat de retour -->
                <section
                    class="space-y-3 rounded-2xl border border-t-4 border-ifosup-gray-200 bg-white p-5 text-sm print:break-inside-avoid"
                    :class="
                        loan.return?.condition === 'damaged'
                            ? 'border-t-ifosup-red'
                            : 'border-t-ifosup-turquoise'
                    "
                >
                    <h2
                        class="border-b border-ifosup-gray-200 pb-2 font-heading text-sm font-bold text-ifosup-navy uppercase"
                    >
                        Constat de retour
                    </h2>

                    <template v-if="loan.return">
                        <p>
                            <strong class="font-semibold text-ifosup-navy"
                                >Date :</strong
                            >
                            {{ loan.return.recorded_at }}
                        </p>
                        <p class="flex items-center gap-2">
                            <strong class="font-semibold text-ifosup-navy"
                                >État :</strong
                            >
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                :class="
                                    conditionClasses[loan.return.condition] ??
                                    'bg-ifosup-gray-50 text-ifosup-gray-700'
                                "
                            >
                                {{
                                    conditionLabels[loan.return.condition] ??
                                    loan.return.condition
                                }}
                            </span>
                        </p>
                        <p>
                            <strong class="font-semibold text-ifosup-navy"
                                >Accessoires :</strong
                            >
                            {{ loan.return.accessories ?? '-' }}
                        </p>
                        <p>
                            <strong class="font-semibold text-ifosup-navy"
                                >Remarques :</strong
                            >
                            {{ loan.return.notes ?? 'Aucune' }}
                        </p>
                        <img
                            v-if="loan.return.photo_url"
                            :src="loan.return.photo_url"
                            alt="Photo constat de retour"
                            class="mt-2 max-h-52 w-full rounded-xl border border-ifosup-gray-200 object-cover"
                        />
                        <div
                            class="mt-3 space-y-1 border-t border-ifosup-gray-200 pt-3 text-xs"
                        >
                            <p>
                                <strong class="text-ifosup-navy"
                                    >Signature emprunteur :</strong
                                >
                                <span
                                    class="ml-1 font-semibold"
                                    :class="
                                        loan.return.borrower_signed
                                            ? 'text-ifosup-turquoise-dark'
                                            : 'text-ifosup-red-dark'
                                    "
                                >
                                    {{
                                        loan.return.borrower_signed
                                            ? 'Validée'
                                            : 'Manquante'
                                    }}
                                </span>
                            </p>
                            <p>
                                <strong class="text-ifosup-navy"
                                    >Signature responsable ({{
                                        loan.return.recorded_by
                                    }}) :</strong
                                >
                                <span
                                    class="ml-1 font-semibold"
                                    :class="
                                        loan.return.manager_signed
                                            ? 'text-ifosup-turquoise-dark'
                                            : 'text-ifosup-red-dark'
                                    "
                                >
                                    {{
                                        loan.return.manager_signed
                                            ? 'Validée'
                                            : 'Manquante'
                                    }}
                                </span>
                            </p>
                        </div>
                    </template>
                    <p v-else class="text-ifosup-gray-500">
                        Matériel non encore restitué.
                    </p>
                </section>
            </div>
        </div>
    </div>
</template>
