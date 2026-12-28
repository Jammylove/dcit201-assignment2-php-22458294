<?php
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filename = $basename . '.' . $exporter->getFileExtension();
    file_put_contents($folder . '/' . $filename, $exporter->export($rows));

    return 'output/' . $filename;
}

$rows = [
    ['Name' => 'Ama', 'Score' => 85, 'Grade' => 'A'],
    ['Name' => 'Kofi', 'Score' => 72, 'Grade' => 'B'],
    ['Name' => 'Esi', 'Score' => 90, 'Grade' => 'A'],
];

$exporters = [
    new CsvExporter('Student Scores', date('Y-m-d')),
    new MarkdownExporter('Student Scores', date('Y-m-d')),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to: ' . saveReport($exporter, $rows, 'scores') . PHP_EOL;
    echo PHP_EOL;
}

try {
    $bad = new ReportExporter('Test', date('Y-m-d'));
} catch (Throwable $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}