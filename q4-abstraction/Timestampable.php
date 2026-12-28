<?php
// Name: Afful Desmond Baidoo | Student ID: 22450731 | Question: 4

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}