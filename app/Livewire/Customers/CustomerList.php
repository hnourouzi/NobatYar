<?php

namespace App\Livewire\Customers;

use App\Services\CustomerService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('مشتریان')]
class CustomerList extends Component
{
    public string $search = '';

    public function render(CustomerService $customerService): View
    {
        $customers = trim($this->search) === ''
            ? $customerService->listWithAppointmentCounts()
            : $customerService->search($this->search);

        return view('livewire.customers.customer-list', [
            'customers' => $customers,
        ]);
    }
}
