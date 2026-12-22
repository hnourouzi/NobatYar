<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('مشتریان')]
class CustomerList extends Component
{
    public string $search = '';

    /**
     * @return Collection<int, Customer>
     */
    public function customers(CustomerService $customerService): Collection
    {
        if (trim($this->search) === '') {
            return Customer::query()
                ->withCount('appointments')
                ->orderBy('name')
                ->limit(50)
                ->get();
        }

        return $customerService->search($this->search)->loadCount('appointments');
    }

    public function render(CustomerService $customerService): View
    {
        return view('livewire.customers.customer-list', [
            'customers' => $this->customers($customerService),
        ]);
    }
}
