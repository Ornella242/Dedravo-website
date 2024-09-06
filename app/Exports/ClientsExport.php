<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClientsExport implements FromCollection , WithHeadings, WithStyles, WithColumnWidths
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection()
    {

        return User::where('role_id', 2)
        ->select('nom', 'prenom', 'email', 'numero','adresse')
        ->orderBy('nom', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'Noms',
            'Prénoms',
            'Emails',
            'Téléphones',
            'Adresses'
        ];
    }

    /**
     * Appliquer des styles aux en-têtes
     *
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Appliquer le style gras à la première ligne
            1 => ['font' => ['bold' => true],
                 'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                  'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'F9DD00']
                ]
                 ]
        ];
    }

      /**
     * Définir la largeur des colonnes
     *
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 20,
            'C' => 50,
            'D' => 40,
            'E' => 45,

        ];
    }
}
