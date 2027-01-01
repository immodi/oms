<?php

namespace App\Models;

use App\Enums\CustomerStatus;
use App\Interfaces\Arrayable;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

#[UseFactory(CustomerFactory::class)]
class Customer extends Model implements Arrayable
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'status'];

    protected function casts(): array
    {
        return [
            'status' => CustomerStatus::class,
        ];
    }

    #[Override]
    public static function fromArray(array $data): static
    {
        return new static($data);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
