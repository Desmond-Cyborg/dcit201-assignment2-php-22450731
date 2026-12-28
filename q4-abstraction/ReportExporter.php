<?php
// Name: Afful Desmond Baidoo | Student ID: 22450731 | Question: 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return 'Records: ' . $count . PHP_EOL . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = array_keys($rows[0] ?? []);
        $output = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $output[] = $this->formatRow($row);
        }

        $output[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $output);
    }
}