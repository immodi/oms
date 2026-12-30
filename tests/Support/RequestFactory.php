<?php

namespace Tests\Support;

use Illuminate\Http\Request;

class RequestFactory
{
    public static function create(string $route, string $method, array $data = []): Request
    {
        return Request::create($route, $method, $data);
    }
}
