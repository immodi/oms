<?php

namespace App\Services\ArrayExporter;

use App\Interfaces\ArrayExporter;

class CsvArrayExporter implements ArrayExporter
{
    public function export(array $array): string
    {
        if (empty($array)) {
            return '';
        }

        $rows = array_is_list($array) && is_array($array[0]) ? $array : [$array];

        $stream = fopen('php://temp', 'r+');

        // Write CSV headers
        fputcsv($stream, array_keys($rows[0]), ',', '"', '');

        // Write CSV rows
        foreach ($rows as $row) {
            fputcsv($stream, $row, ',', '"', '');
        }

        rewind($stream);

        $csv = stream_get_contents($stream);

        fclose($stream);

        return $csv;
    }
}
