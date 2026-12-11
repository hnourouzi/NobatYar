<?php

namespace App\Services;

use App\DTOs\Customers\CustomerData;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection;

/**
 * Customer lookup, creation, and search.
 */
class CustomerService
{
    /**
     * Find a customer by phone or create a new one.
     */
    public function findOrCreate(string $name, string $phone): Customer
    {
        $custumer = Customer::firstOrCreate(['phone' => $phone], ['name' => $name]);
        return $custumer;
    }

    /**
     * Update customer attributes.
     */
    public function update(Customer $customer, CustomerData $data): Customer
    {
        $customerData = [
            'name'  => $data->name,
            'phone' => $data->phone
        ];

        $customer->updated($customerData);
        $customer->refresh();

        return $customer;
    }

    /**
     * Load a customer with their appointments.
     */
    public function getWithAppointments(Customer $customer): Customer
    {
        $customer->load('appointments');
        return $customer;
    }

    /**
     * Search customers by name or phone.
     *
     * @return Collection<int, Customer>
     */
    public function search(string $query): Collection
    {
        return Customer::where('name', 'like', "%$query%")
            ->orWhere('phone', 'like', "%$query%")
            ->get();
    }
}
