<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EquipmentExportController extends Controller
{
    public function export(): StreamedResponse
    {
        $items = Equipment::query()
            ->with(['category', 'openLoan.user'])
            ->orderBy('inventory_code')
            ->get();

        $conditionLabels = [
            'good' => 'bon',
            'worn' => 'usé',
            'damaged' => 'abîmé',
            'out_of_service' => 'hors service',
        ];

        return response()->streamDownload(function () use ($items, $conditionLabels): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // BOM UTF-8 pour qu'Excel affiche correctement les accents français
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'N° inventaire',
                'Catégorie',
                'Désignation',
                'État',
                'Local',
                'Prêté à',
                'Retour prévu',
                'Remarque',
            ], ';', '"', '');

            foreach ($items as $item) {
                $openLoan = $item->openLoan;
                $dueAt = $openLoan !== null
                    ? Carbon::parse($openLoan->due_at)->toDateString()
                    : '';

                fputcsv($handle, [
                    $item->inventory_code,
                    $item->category->name ?? '',
                    $item->name,
                    $conditionLabels[$item->condition] ?? $item->condition,
                    $item->location,
                    $openLoan?->user->name ?? '',
                    $dueAt,
                    $item->notes ?? '',
                ], ';', '"', '');
            }

            fclose($handle);
        }, 'inventaire-reserve.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
