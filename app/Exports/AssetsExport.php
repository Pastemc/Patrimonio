<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AssetsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $assets;
    protected $title;

    public function __construct($assets, $title)
    {
        $this->assets = $assets;
        $this->title = $title;
    }

    public function collection()
    {
        return $this->assets;
    }

    public function headings(): array
    {
        return [
            'Código',
            'Nombre',
            'Descripción',
            'Categoría',
            'Ubicación',
            'Proveedor',
            'Marca',
            'Modelo',
            'Serie',
            'Precio Compra',
            'Fecha Compra',
            'Valor Actual',
            'Condición',
            'Estado',
            'Observaciones'
        ];
    }

    public function map($asset): array
    {
        return [
            $asset->code,
            $asset->name,
            $asset->description,
            $asset->category->name,
            $asset->location->name,
            $asset->supplier ? $asset->supplier->name : 'N/A',
            $asset->brand ?? 'N/A',
            $asset->model ?? 'N/A',
            $asset->serial_number ?? 'N/A',
            number_format($asset->purchase_price, 2),
            $asset->purchase_date ? $asset->purchase_date->format('d/m/Y') : 'N/A',
            number_format($asset->current_value, 2),
            $asset->condition,
            $asset->status,
            $asset->observations ?? 'N/A'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Estilo del encabezado
        $sheet->getStyle('A1:O1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '10b981']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // Ajustar ancho de columnas
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(40);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(25);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(15);
        $sheet->getColumnDimension('K')->setWidth(15);
        $sheet->getColumnDimension('L')->setWidth(15);
        $sheet->getColumnDimension('M')->setWidth(15);
        $sheet->getColumnDimension('N')->setWidth(15);
        $sheet->getColumnDimension('O')->setWidth(30);

        // Altura de filas
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Bordes
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A1:O{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '999999']
                ]
            ]
        ]);

        return [];
    }

    public function title(): string
    {
        return 'Activos';
    }
}