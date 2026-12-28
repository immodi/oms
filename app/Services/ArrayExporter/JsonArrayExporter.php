<?php

namespace App\Services\ArrayExporter;

use App\Interfaces\ArrayExporter;

class JsonArrayExporter implements ArrayExporter
{
    public function export(array $array): string
    {
        $lines = [];

        foreach ($array as $index => $item) {
            $lines[] = sprintf('    %s: %s', json_encode((string) $index), json_encode($item));
        }

        $string = "{\n".implode(",\n", $lines)."\n}";

        return $string;
    }
}
