<?php

namespace App\Livewire\Appointments;

use App\Concerns\ValidatesWithFormRequest;
use App\DTOs\Appointments\BookAppointmentData;
use App\Http\Requests\Appointments\BookAppointmentRequest;
use App\Services\AppointmentService;
use App\Services\ServiceService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('ثبت نوبت')]
class BookAppointment extends Component
{
    use ValidatesWithFormRequest;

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

    protected AppointmentService $appointmentService;

    public function boot(AppointmentService $appointmentService): void
    {
        $this->appointmentService = $appointmentService;
    }

    public function mount(): void
    {
        $this->appointment_date = now()->toDateString();
    }

    public function updatedServiceIds(): void
    {
        $this->refreshSlots();
    }

    public function updatedAppointmentDate(): void
    {
        $this->refreshSlots();
    }

    public function toggleService(int $serviceId): void
    {
        if (in_array($serviceId, $this->service_ids, true)) {
            $this->service_ids = array_values(array_filter(
                $this->service_ids,
                fn (int $id): bool => $id !== $serviceId,
            ));
        } else {
            $this->service_ids[] = $serviceId;
        }

        $this->refreshSlots();
    }

    public function selectTime(string $time): void
    {
        $this->start_time = $time;
    }

    public function book(): void
    {
        $validated = $this->validateWithFormRequest(BookAppointmentRequest::class);

        try {
            $this->appointmentService->book(BookAppointmentData::from($validated));
        } catch (\RuntimeException $exception) {
            $this->addError('start_time', $exception->getMessage());

            return;
        }

        session()->flash('success', 'نوبت ثبت شد.');

        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render(ServiceService $serviceService): View
    {
        return view('livewire.appointments.book-appointment', [
            'services' => $serviceService->active(),
        ]);
    }

    private function refreshSlots(): void
    {
        if ($this->service_ids === [] || $this->appointment_date === '') {
            $this->availableSlots = [];
            $this->start_time = '';

            return;
        }

        $this->availableSlots = $this->appointmentService->getAvailableSlotsForServices(
            $this->appointment_date,
            $this->service_ids,
        );

        if ($this->start_time !== '' && ! in_array($this->start_time, $this->availableSlots, true)) {
            $this->start_time = '';
        }
    }
}
