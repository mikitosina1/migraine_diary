<?php

namespace Modules\MigraineDiary\App\Services;

use TCPDF;

use function is_array;

/**
 * Renders migraine report rows into a PDF binary string.
 */
class PdfExportService
{
    /**
     * Generate a PDF document for the requested report period.
     *
     * @param  list<array<string, mixed>>  $rows  Flat report rows.
     * @param  string  $period  Period label/key included in the PDF heading.
     *
     * @return string Raw PDF binary content.
     */
    public function generate(array $rows, string $period, string $firstName = '', string $lastName = ''): string
    {
        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $locale = app()->getLocale();
        $labels = trans('migrainediary::migraine_diary.pdf_report', [], $locale);
        if (!is_array($labels)) {
            $labels = [];
        }
        $pdf->SetCreator(config('app.name', 'Migraine Diary'));
        $pdf->SetTitle($labels['title'] ?? 'Migraine Report');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 10);
        $pdf->AddPage();
        // Helvetica does not contain Cyrillic glyphs; TCPDF's bundled DejaVu Sans does.
        $pdf->SetFont('dejavusans', '', 9);

        $profile = trans('migrainediary::migraine_diary.report_profile', [], $locale);
        if (!is_array($profile)) {
            $profile = [];
        }
        $pdf->writeHTML(
            $this->buildHtml($rows, $period, $labels, $profile, $firstName, $lastName),
            true,
            false,
            true,
            false,
            ''
        );

        return $pdf->Output('', 'S');
    }

    /**
     * Build escaped HTML consumed by TCPDF.
     *
     * @param  list<array<string, mixed>>  $rows  Flat report rows.
     * @param  string  $period  Period label/key included in the report.
     *
     * @return string Safe HTML table markup.
     */
    private function buildHtml(
        array $rows,
        string $period,
        array $labels,
        array $profile,
        string $firstName,
        string $lastName
    ): string {
        $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $periodLabel = $labels['periods'][$period] ?? $period;
        $title = $labels['title'] ?? 'Migraine Report';
        $html = '<h2>'.$escape($title).'</h2><p><strong>'.$escape($labels['period'] ?? 'Period').':</strong> '.$escape(
                $periodLabel
            ).'</p>';
        $html .= '<p><strong>'.$escape($profile['name'] ?? 'First name').':</strong> '.$escape($firstName)
            .' &nbsp; <strong>'.$escape($profile['lastname'] ?? 'Last name').':</strong> '.$escape($lastName).'</p>';

        if ($rows === []) {
            return $html.'<p>'.$escape($labels['empty'] ?? 'No attacks recorded for this period.').'</p>';
        }

        $columns = [
            'Date' => $labels['columns'][0] ?? 'Date',
            'Pain Level' => $labels['columns'][1] ?? 'Pain Level',
            'Duration' => $labels['columns'][2] ?? 'Duration',
            'Symptoms' => $labels['columns'][3] ?? 'Symptoms',
            'Triggers' => $labels['columns'][4] ?? 'Triggers',
            'Medications' => $labels['columns'][5] ?? 'Medications',
            'Notes' => $labels['columns'][6] ?? 'Notes',
        ];
        $html .= '<table border="1" cellpadding="4" cellspacing="0"><thead><tr>';

        foreach ($columns as $label) {
            $html .= '<th><strong>'.$escape($label).'</strong></th>';
        }

        $html .= '</tr></thead><tbody>';

        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($columns as $key => $label) {
                $value = (string)($row[$key] ?? '');
                $html .= '<td>'.$escape($value).'</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }
}
