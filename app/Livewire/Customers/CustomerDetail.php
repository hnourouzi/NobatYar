<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('جزئیات مشتری')]
class CustomerDetail extends Component
{
    public Customer $customer;

    public function mount(Customer $customer, CustomerService $customerService): void
    {
        $this->customer = $customerService->getWithAppointments($customer);
    }

    public function render(): View
    {
        return view('livewire.customers.customer-detail');
    }
}
