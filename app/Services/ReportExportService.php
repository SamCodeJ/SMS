<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportExportService
{
    /**
     * Export data to specified format.
     */
    public function export(Collection $data, string $format, string $filename = null): string
    {
        $filename = $filename ?? 'report_' . now()->format('Y-m-d_H-i-s');
        
        return match($format) {
            'pdf' => $this->exportToPdf($data, $filename),
            'excel' => $this->exportToExcel($data, $filename),
            'csv' => $this->exportToCsv($data, $filename),
            default => throw new \InvalidArgumentException("Unsupported export format: {$format}"),
        };
    }

    /**
     * Export data to PDF format.
     */
    protected function exportToPdf(Collection $data, string $filename): string
    {
        $html = $this->generateHtmlTable($data);
        
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        $pdfContent = $dompdf->output();
        $filePath = 'reports/' . $filename . '.pdf';
        
        Storage::put($filePath, $pdfContent);
        
        return $filePath;
    }

    /**
     * Export data to Excel format.
     */
    protected function exportToExcel(Collection $data, string $filename): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        if ($data->isEmpty()) {
            $sheet->setCellValue('A1', 'No data available');
        } else {
            // Set headers
            $headers = array_keys($data->first());
            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '1', $this->formatHeader($header));
                $sheet->getStyle($column . '1')->getFont()->setBold(true);
                $column++;
            }
            
            // Set data
            $row = 2;
            foreach ($data as $item) {
                $column = 'A';
                foreach ($headers as $header) {
                    $sheet->setCellValue($column . $row, $item[$header] ?? '');
                    $column++;
                }
                $row++;
            }
            
            // Auto-size columns
            foreach (range('A', $column) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }
        
        $writer = new Xlsx($spreadsheet);
        $filePath = 'reports/' . $filename . '.xlsx';
        $fullPath = storage_path('app/' . $filePath);
        
        // Create directory if it doesn't exist
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }
        
        $writer->save($fullPath);
        
        return $filePath;
    }

    /**
     * Export data to CSV format.
     */
    protected function exportToCsv(Collection $data, string $filename): string
    {
        $filePath = 'reports/' . $filename . '.csv';
        $fullPath = storage_path('app/' . $filePath);
        
        // Create directory if it doesn't exist
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }
        
        $handle = fopen($fullPath, 'w');
        
        if ($data->isEmpty()) {
            fputcsv($handle, ['No data available']);
        } else {
            // Write headers
            $headers = array_keys($data->first());
            fputcsv($handle, array_map([$this, 'formatHeader'], $headers));
            
            // Write data
            foreach ($data as $item) {
                $row = [];
                foreach ($headers as $header) {
                    $row[] = $item[$header] ?? '';
                }
                fputcsv($handle, $row);
            }
        }
        
        fclose($handle);
        
        return $filePath;
    }

    /**
     * Generate HTML table for PDF export.
     */
    protected function generateHtmlTable(Collection $data): string
    {
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .header { margin-bottom: 20px; }
        .title { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
        .meta { font-size: 14px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Report</div>
        <div class="meta">Generated on ' . now()->format('Y-m-d H:i:s') . '</div>
    </div>';

        if ($data->isEmpty()) {
            $html .= '<p>No data available</p>';
        } else {
            $html .= '<table>';
            
            // Headers
            $headers = array_keys($data->first());
            $html .= '<thead><tr>';
            foreach ($headers as $header) {
                $html .= '<th>' . htmlspecialchars($this->formatHeader($header)) . '</th>';
            }
            $html .= '</tr></thead>';
            
            // Data rows
            $html .= '<tbody>';
            foreach ($data as $item) {
                $html .= '<tr>';
                foreach ($headers as $header) {
                    $html .= '<td>' . htmlspecialchars($item[$header] ?? '') . '</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</tbody>';
            
            $html .= '</table>';
        }

        $html .= '</body></html>';
        
        return $html;
    }

    /**
     * Format header for display.
     */
    protected function formatHeader(string $header): string
    {
        return ucwords(str_replace('_', ' ', $header));
    }

    /**
     * Get supported export formats.
     */
    public function getSupportedFormats(): array
    {
        return [
            'pdf' => 'PDF',
            'excel' => 'Excel',
            'csv' => 'CSV',
        ];
    }

    /**
     * Get file MIME type by format.
     */
    public function getMimeType(string $format): string
    {
        return match($format) {
            'pdf' => 'application/pdf',
            'excel' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'csv' => 'text/csv',
            default => 'application/octet-stream',
        };
    }

    /**
     * Get file extension by format.
     */
    public function getFileExtension(string $format): string
    {
        return match($format) {
            'pdf' => 'pdf',
            'excel' => 'xlsx',
            'csv' => 'csv',
            default => 'txt',
        };
    }

    /**
     * Validate export format.
     */
    public function isValidFormat(string $format): bool
    {
        return in_array($format, array_keys($this->getSupportedFormats()));
    }

    /**
     * Get file size in human readable format.
     */
    public function getFileSize(string $filePath): string
    {
        $fullPath = storage_path('app/' . $filePath);
        
        if (!file_exists($fullPath)) {
            return 'N/A';
        }
        
        $size = filesize($fullPath);
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;
        
        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }
        
        return round($size, 2) . ' ' . $units[$unitIndex];
    }
} 