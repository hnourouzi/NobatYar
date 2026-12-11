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
        //
    }

    /**
     * Update customer attributes.
     */
    public function update(Customer $customer, CustomerData $data): Customer
    {
        //
    }

    /**
     * Load a customer with their appointments.
     */
    public function getWithAppointments(Customer $customer): Customer
    {
        //
    }

    /**
     * Search customers by name or phone.
     *
     * @return Collection<int, Customer>
     */
    public function search(string $query): Collection
    {
        //
    }
}
