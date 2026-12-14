<?php

namespace Modules\MigraineDiary\App\Services;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

readonly class ExcelExportService implements FromArray, WithStyles
{
    public function __construct(
        private array $data,
        private string $firstName = '',
        private string $lastName = '',
        private string $locale = 'en',
    ) {
    }

    public function array(): array
    {
        $profile = trans('migrainediary::migraine_diary.report_profile', [], $this->locale);
        if (!is_array($profile)) {
            $profile = [];
        }

        $headings = trans('migrainediary::migraine_diary.pdf_report.columns', [], $this->locale);
        if (!is_array($headings)) {
            $headings = ['Date', 'Pain Level', 'Duration', 'Symptoms', 'Triggers', 'Medications', 'Notes'];
        }

        return [
            [$profile['name'] ?? 'First name', $this->firstName],
            [$profile['lastname'] ?? 'Last name', $this->lastName],
            [],
            $headings,
            ...array_map(array_values(...), $this->data),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A4:G4')->getFont()->setBold(true);
        $sheet->getStyle('A1:B2')->getFont()->setBold(true);

        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return [
            'B5:B103' => [
                'font' => ['color' => ['rgb' => 'FF0000']],
            ],
        ];
    }
}
