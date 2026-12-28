<?php
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function __construct(string $title, string $date)
    {
        parent::__construct($title, $date);
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return '# ' . $this->title . PHP_EOL
            . 'Date: ' . $this->date . PHP_EOL . PHP_EOL
            . $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}