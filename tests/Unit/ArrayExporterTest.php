<?php

namespace Tests\Unit;

use App\Interfaces\ArrayExporter;
use App\Services\ArrayExporter\CsvArrayExporter;
use App\Services\ArrayExporter\JsonArrayExporter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ArrayExporterTest extends TestCase
{
    #[DataProvider('exporters')]
    public function test_exporters_implement_array_exporter(
        ArrayExporter $exporter,
        string $expected
    ): void {
        $data = [
            'name' => 'Ahmed',
            'email' => 'ahmed@example.com',
        ];
        $result = $exporter->export($data);

        $this->assertEquals($expected, $result);
    }

    public static function exporters(): array
    {
        return [
            'JSON exporter' => [
                new JsonArrayExporter,
                json_encode([
                    'name' => 'Ahmed',
                    'email' => 'ahmed@example.com',
                ], JSON_PRETTY_PRINT),
            ],
            'CSV exporter' => [
                new CsvArrayExporter,
                "name,email\nAhmed,ahmed@example.com\n",
            ],
        ];
    }
}
