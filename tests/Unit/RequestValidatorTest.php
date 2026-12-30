<?php

namespace Tests\Unit;

use App\Enums\CustomerStatus;
use App\Models\Customer;
use App\Support\RequestValidator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Tests\Support\RequestFactory;
use Tests\TestCase;

class RequestValidatorTest extends TestCase
{
    public function test_valid_data_returns_customer(): void
    {
        $customer = $this->validate([
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'status' => 'active',
        ]);

        $this->assertInstanceOf(Customer::class, $customer);
        $this->assertSame('Jane', $customer->name);
        $this->assertSame('jane@example.com', $customer->email);
        $this->assertSame(CustomerStatus::Active, $customer->status);
    }

    public function test_invalid_data_fails_validation(): void
    {
        $this->expectException(ValidationException::class);

        $this->validate([
            'name' => '',
            'email' => 'not-an-email',
            'status' => 'nope',
        ]);
    }

    private function validate(array $data, string $method = 'POST'): Customer
    {
        $request = RequestFactory::create('/customer/create', $method, $data);

        return (new RequestValidator($request))->validate(Customer::class, [
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email'],
            'status' => ['required', Rule::enum(CustomerStatus::class)],
        ]);
    }
}
