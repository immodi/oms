<?php

namespace App\Interfaces;

interface ArrayExporter
{
    public function export(array $array): string;
}
