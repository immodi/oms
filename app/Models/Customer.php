<?php

namespace App\Models;

use App\Enums\CustomerStatus;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(CustomerFactory::class)]
class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'status'];

    protected function casts(): array
    {
        return [
            'status' => CustomerStatus::class,
        ];
    }
}
