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
     * Find a customer by phone or create a new one, updating the name when found.
     */
    public function findOrCreate(string $name, string $phone): Customer
    {
        $customer = Customer::query()->firstOrNew(['phone' => $phone]);
        $customer->name = $name;
        $customer->save();

        return $customer;
    }

    /**
     * Update customer attributes.
     */
    public function update(Customer $customer, CustomerData $data): Customer
    {
        $customer->update([
            'name' => $data->name,
            'phone' => $data->phone,
        ]);

        return $customer->fresh();
    }

    /**
     * Load a customer with their appointment history.
     */
    public function getWithAppointments(Customer $customer): Customer
    {
        return $customer->load([
            'appointments' => fn ($query) => $query
                ->with('services')
                ->orderByDesc('appointment_date')
                ->orderByDesc('start_time'),
        ]);
    }

    /**
     * Search customers by name or phone.
     *
     * @return Collection<int, Customer>
     */
    public function search(string $query): Collection
    {
        $term = '%'.$query.'%';

        return Customer::query()
            ->withCount('appointments')
            ->where(function ($builder) use ($term): void {
                $builder
                    ->where('name', 'like', $term)
                    ->orWhere('phone', 'like', $term);
            })
            ->orderBy('name')
            ->limit(50)
            ->get();
    }

    /**
     * List customers with appointment counts.
     *
     * @return Collection<int, Customer>
     */
    public function listWithAppointmentCounts(): Collection
    {
        return Customer::query()
            ->withCount('appointments')
            ->orderBy('name')
            ->limit(50)
            ->get();
    }
}
