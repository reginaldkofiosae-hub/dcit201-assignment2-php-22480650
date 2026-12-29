<?php
declare(strict_types=1);

// Name: REGINALD OSAE | Student ID: 22480650 | Question 4

require_once __DIR__ . '/Exportable.php';

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
        if (trim($title) === '' || trim($date) === '') {
            throw new InvalidArgumentException('Report title and date cannot be empty.');
        }
    }

    /** @param array<int, string> $columns */
    abstract protected function formatHeader(array $columns): string;

    /** @param array<string, mixed> $row */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: {$count}\n" . $this->stamp($this->date);
    }

    /** @param array<int, array<string, mixed>> $rows */
    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatHeader([]) . "\n" . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}
