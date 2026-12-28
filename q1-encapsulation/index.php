<?php
// Name: AFFUL DESMOND BAIDOO | Student ID: 22450731 | Question: 1

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22450731', 'Afful Desmond Baidoo');

echo 'Student: ' . $record->getName() . PHP_EOL;

echo 'Add DCIT 201: ';
var_export($record->addScore('DCIT 201', 85.0));
echo PHP_EOL;

echo 'Add DCIT 202: ';
var_export($record->addScore('DCIT 202', 72.5));
echo PHP_EOL;

echo 'Add score above 100: ';
var_export($record->addScore('DCIT 203', 105.0));
echo PHP_EOL;

echo 'Add duplicate DCIT 201: ';
var_export($record->addScore('DCIT 201', 90.0));
echo PHP_EOL;

echo 'Add badly formatted course code: ';
var_export($record->addScore('Dcit 204', 60.0));
echo PHP_EOL;

echo 'Courses recorded: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 202 grade: ' . $record->getGrade('DCIT 202') . PHP_EOL;
echo 'Missing course grade: ' . $record->getGrade('DCIT 299') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo 'Empty name rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    var_dump($record->scores);
} catch (Error $error) {
    echo 'Private scores protected: ' . $error->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '87654321';
} catch (Error $error) {
    echo 'Readonly student ID protected: ' . $error->getMessage() . PHP_EOL;
}