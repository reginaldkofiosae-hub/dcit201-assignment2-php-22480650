<?php
declare(strict_types=1);

// Name: REGINALD OSAE | Student ID: 22480650 | Question 4

interface Exportable
{
    /** @param array<int, array<string, mixed>> $rows */
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
