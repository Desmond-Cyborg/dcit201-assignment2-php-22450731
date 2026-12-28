<?php
// Name: Afful Desmond Baidoo | Student ID: 22450731 | Question: 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . '.' . $e->getFileExtension();
    $fullPath = $outputDirectory . '/' . $filename;

    if (file_put_contents($fullPath, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save report: ' . $fullPath);
    }

    return 'output/' . $filename;
}