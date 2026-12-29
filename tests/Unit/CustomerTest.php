<?php

namespace Tests\Unit;

use App\Enums\CustomerStatus;
use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_be_created(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'status' => CustomerStatus::Active,
        ]);

        $this->assertModelExists($customer);
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'status' => CustomerStatus::Active->value,
        ]);
    }

    public function test_customers_can_be_listed(): void
    {
        Customer::factory()->count(2)->create();

        $customers = Customer::all();

        $this->assertCount(2, $customers);
    }

    public function test_customer_can_be_updated(): void
    {
        $customer = Customer::factory()->create();
        $originalName = $customer->name;

        $customer->update([
            'name' => 'Updated Name',
            'status' => CustomerStatus::Inactive,
        ]);

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Updated Name',
            'status' => CustomerStatus::Inactive->value,
        ]);
        $this->assertNotEquals($originalName, $customer->refresh()->name);
    }

    public function test_customer_can_be_deleted(): void
    {
        $customer = Customer::factory()->create();

        $customer->delete();

        $this->assertModelMissing($customer);
        $this->assertDatabaseCount('customers', 0);
    }
}
