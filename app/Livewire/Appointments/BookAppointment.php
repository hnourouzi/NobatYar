<?php

namespace App\Livewire\Appointments;

use App\DTOs\Appointments\BookAppointmentData;
use App\Http\Requests\Appointments\BookAppointmentRequest;
use App\Models\Customer;
use App\Services\AppointmentService;
use App\Services\ServiceService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('رزرو نوبت')]
class BookAppointment extends Component
{
    public bool $useExistingCustomer = false;

    public ?int $customer_id = null;

    public string $customer_name = '';

    public string $customer_phone = '';

    /** @var array<int> */
    public array $service_ids = [];

    public string $appointment_date = '';

    public string $start_time = '';

    public ?string $notes = null;

    /** @var array<int, string> */
    public array $availableSlots = [];

    public function mount(): void
    {
        $this->appointment_date = now()->toDateString();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['service_ids', 'appointment_date'], true)) {
            $this->loadAvailableSlots();
        }
    }

    public function loadAvailableSlots(AppointmentService $appointmentService): void
    {
        if ($this->service_ids === [] || $this->appointment_date === '') {
            $this->availableSlots = [];
            $this->start_time = '';

            return;
        }

        $this->availableSlots = $appointmentService->getAvailableSlotsForServices(
            $this->appointment_date,
            $this->service_ids,
        );

        if ($this->start_time !== '' && ! in_array($this->start_time, $this->availableSlots, true)) {
            $this->start_time = '';
        }
    }

    public function book(AppointmentService $appointmentService): void
    {
        if ($this->useExistingCustomer) {
            $this->customer_name = '';
            $this->customer_phone = '';
        } else {
            $this->customer_id = null;
        }

        $validated = $this->validate((new BookAppointmentRequest)->rules());

        try {
            $appointmentService->book(BookAppointmentData::from($validated));
        } catch (\RuntimeException $exception) {
            Flux::toast(variant: 'danger', text: $exception->getMessage());

            return;
        }

        Flux::toast(variant: 'success', text: 'نوبت با موفقیت ثبت شد.');

        $this->redirectRoute('appointments.index', navigate: true);
    }

    public function render(ServiceService $serviceService): View
    {
        return view('livewire.appointments.book-appointment', [
            'services' => $serviceService->active(),
            'customers' => Customer::query()->orderBy('name')->get(),
        ]);
    }
}
