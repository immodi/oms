<?php

namespace App\Support;

use App\Interfaces\Arrayable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class RequestValidator
{
    public function __construct(
        private Request $request
    ) {}

    /**
     * @template T of Arrayable
     *
     * @param  class-string<T>  $class
     * @param  array<string, array<int, string|ValidationRule>>  $rules
     * @return T
     */
    public function validate(string $class, array $rules): Arrayable
    {
        $validated = $this->request->validate($rules);

        return $class::fromArray($validated);
    }
}
