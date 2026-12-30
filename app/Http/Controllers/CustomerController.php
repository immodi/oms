<?php

namespace App\Http\Controllers;

use App\Enums\CustomerStatus;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = Customer::all();

        return view('customer.index', ['customers' => $customers]);
    }

    public function create(): View
    {
        return view('customer.create', ['statuses' => CustomerStatus::cases()]);
    }

    public function edit(int $id): RedirectResponse|View
    {
        $customer = Customer::find($id);
        if (! $customer) {
            return redirect()
                ->route('customer.index')
                ->with('error', sprintf('Customer with id: %d, not found', $id));
        }

        return view('customer.edit', ['statuses' => CustomerStatus::cases(), 'customer' => $customer]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email'],
            'status' => ['required', Rule::enum(CustomerStatus::class)],
        ]);

        Customer::create($validated);

        return redirect()
            ->route('customer.index')
            ->with('success', 'Customer created successfuly!');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email'],
            'status' => ['required', Rule::enum(CustomerStatus::class)],
        ]);

        $customer = Customer::find($id);
        if (! $customer) {
            return redirect()
                ->route('customer.index')
                ->with('error', sprintf('Customer with id: %d, not found', $id));
        }

        $customer->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('customer.index')
            ->with('success', 'Customer updated successfuly!');
    }

    public function destroy(int $id): RedirectResponse
    {
        $customer = Customer::find($id);
        if (! $customer) {
            return redirect()
                ->route('customer.index')
                ->with('error', sprintf('Customer with id: %d, not found', $id));
        }

        $customer->delete();

        return redirect()
            ->route('customer.index')
            ->with('destroy', sprintf('Customer with id: %d, deleted successfuly', $id));
    }
}
