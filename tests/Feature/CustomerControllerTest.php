<?php

namespace Tests\Feature;

use App\Enums\CustomerStatus;
use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customers_can_be_listed(): void
    {
        $customers = Customer::factory()->count(2)->create();

        $response = $this->get('/customer');

        $response->assertOk();
        foreach ($customers as $customer) {
            $response->assertSee($customer->name);
            $response->assertSee($customer->email);
        }
    }

    public function test_create_customer_form_is_rendered(): void
    {
        $response = $this->get('/customer/create');

        $response->assertOk();
        $response->assertSee('Add customer');
    }

    public function test_edit_customer_form_is_rendered(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->get("/customer/edit/{$customer->id}");

        $response->assertOk();
        $response->assertSee($customer->name);
        $response->assertSee($customer->email);
    }

    public function test_editing_missing_customer_redirects_with_error(): void
    {
        $response = $this->get('/customer/edit/999');

        $response->assertRedirect(route('customer.index'));
        $response->assertSessionHas('error', 'Customer with id: 999, not found');
    }

    public function test_customer_created_successfuly(): void
    {
        $response = $this->post('/customer/create', [
            'name' => 'name',
            'email' => 'email@email.com',
            'status' => 'active',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('customer.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseHas('customers', [
            'name' => 'name',
            'email' => 'email@email.com',
            'status' => CustomerStatus::Active->value,
        ]);
    }

    public function test_customer_creation_failed(): void
    {
        $response = $this->post('/customer/create', [
            'name' => '',
            'email' => '@email.com',
            'status' => 'not_valid',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'status']);

        $this->assertDatabaseCount('customers', 0);
    }

    public function test_customer_updated_successfuly(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->put("/customer/edit/{$customer->id}", [
            'name' => 'test2',
            'email' => 'email@email.com',
            'status' => 'inactive',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('customer.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'test2',
            'email' => 'email@email.com',
            'status' => CustomerStatus::Inactive->value,
        ]);
    }

    public function test_customer_update_failed(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->put("/customer/edit/{$customer->id}", [
            'name' => '',
            'email' => '@email.com',
            'status' => 'not_valid',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'status']);

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
        ]);
    }

    public function test_updating_missing_customer_redirects_with_error(): void
    {
        $response = $this->put('/customer/edit/999', [
            'name' => 'test2',
            'email' => 'email@email.com',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('customer.index'));
        $response->assertSessionHas('error', 'Customer with id: 999, not found');
        $this->assertDatabaseCount('customers', 0);
    }

    public function test_customer_deleted_successfuly(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->delete("/customer/delete/{$customer->id}");

        $response->assertRedirect(route('customer.index'));
        $response->assertSessionHas('destroy');

        $this->assertDatabaseCount('customers', 0);
        $this->assertModelMissing($customer);
    }

    public function test_deleting_missing_customer_redirects_with_error(): void
    {
        $response = $this->delete('/customer/delete/999');

        $response->assertRedirect(route('customer.index'));
        $response->assertSessionHas('error', 'Customer with id: 999, not found');
    }
}
