<?php
// Name: Afful Desmond Baidoo | Student ID: 22450731 | Question: 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $tableHeader = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . PHP_EOL . $tableHeader . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static fn(mixed $value): string => (string) $value,
            array_values($row)
        );

        return '| ' . implode(' | ', $values) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}