<?php
declare(strict_types=1);

// Name: REGINALD OSAE | Student ID: 22480650 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    /** @param array<int, string> $columns */
    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;

        if ($columns === []) {
            return $heading;
        }

        $labels = array_map(static fn(string $value): string => '| ' . $value, $columns);
        return $heading . "\n" . implode(' ', $labels) . " |\n"
            . implode(' ', array_fill(0, count($columns), '| ---')) . ' |';
    }

    /** @param array<string, mixed> $row */
    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(
            static fn(mixed $value): string => (string) $value,
            array_values($row)
        )) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\nRecords: {$count}\n" . $this->stamp($this->date);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
