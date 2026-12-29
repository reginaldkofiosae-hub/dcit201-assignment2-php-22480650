<?php
declare(strict_types=1);

// Name: REGINALD OSAE | Student ID: 22480650 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    /** @param array<int, string> $columns */
    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    /** @param array<string, mixed> $row */
    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    /** @param array<int, mixed> $values */
    private function csvLine(array $values): string
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new RuntimeException('Could not create temporary CSV stream.');
        }

        fputcsv($stream, array_map(
            static fn(mixed $value): string => (string) $value,
            $values
        ));
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);

        return rtrim($line === false ? '' : $line, "\r\n");
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
