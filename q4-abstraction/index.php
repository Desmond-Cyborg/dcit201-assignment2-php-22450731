<?php
// Name: Afful Desmond Baidoo | Student ID: 22450731 | Question: 4

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/SaveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'DCIT 201' => 82, 'DCIT 202' => 76],
    ['Student' => 'Kojo Asare', 'DCIT 201' => 68, 'DCIT 202' => 71],
    ['Student' => 'Esi Owusu', 'DCIT 201' => 91, 'DCIT 202' => 85],
];

$date = date('Y-m-d');

$csvExporter = new CsvExporter('Student Scores', $date);
$markdownExporter = new MarkdownExporter('Student Scores', $date);

echo "CSV report:" . PHP_EOL;
echo $csvExporter->export($rows) . PHP_EOL . PHP_EOL;

echo "Markdown report:" . PHP_EOL;
echo $markdownExporter->export($rows) . PHP_EOL . PHP_EOL;

$csvPath = saveReport($csvExporter, $rows, 'student-scores');
$markdownPath = saveReport($markdownExporter, $rows, 'student-scores');

echo 'Saved CSV: ' . $csvPath . PHP_EOL;
echo 'Saved Markdown: ' . $markdownPath . PHP_EOL;

try {
    new ReportExporter('Student Scores', $date);
} catch (Error $error) {
    echo 'ReportExporter cannot be instantiated: '
        . $error->getMessage()
        . PHP_EOL;
}