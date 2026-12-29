<?php
declare(strict_types=1);

// Name: REGINALD OSAE | Student ID: 22480650 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Student ID' => '12345678', 'Score' => 84],
    ['Student' => 'Kojo Asare', 'Student ID' => '23456789', 'Score' => 76],
    ['Student' => 'Esi Boateng', 'Student ID' => '34567890', 'Score' => 91],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-29');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-29');

echo "CSV EXPORT\n";
echo $csv->export($rows) . "\n\n";

echo "MARKDOWN EXPORT\n";
echo $markdown->export($rows) . "\n\n";

echo "Saved CSV: " . saveReport($csv, $rows, 'lab-scores') . "\n";
echo "Saved Markdown: " . saveReport($markdown, $rows, 'lab-scores') . "\n";

try {
    // This deliberately attempts to instantiate the abstract class itself.
    new ReportExporter('Test report', '2026-12-29');
} catch (Error $error) {
    echo "Abstract class instantiation rejected: {$error->getMessage()}\\n";
}
