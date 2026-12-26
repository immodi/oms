<?php

namespace App\Models;

use App\Enums\CustomerStatus;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'email', 'status'];

    protected function casts(): array
    {
        return [
            'status' => CustomerStatus::class,
        ];
    }
}
