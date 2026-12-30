<?php

namespace App\Interfaces;

interface Arrayable
{
    public static function fromArray(array $data): static;
}
