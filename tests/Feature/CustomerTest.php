<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_created_successfuly(): void
    {
        $response = $this->post('/customer/create', [
            'name' => 'name',
            'email' => 'email@email.com',
            'status' => 'active',
        ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseCount('customers', 1);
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
}
