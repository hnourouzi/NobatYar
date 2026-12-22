<?php

namespace App\Livewire\Appointments;

use App\Concerns\ValidatesWithFormRequest;
use App\Enums\AppointmentStatus;
use App\Http\Requests\Appointments\CancelAppointmentRequest;
use App\Models\Appointment;
use App\Services\AppointmentService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('نوبت‌ها')]
class AppointmentList extends Component
{
    use ValidatesWithFormRequest;

    public string $filter = 'today';

    public bool $showViewModal = false;

    public bool $showCancelModal = false;

    public ?int $selectedAppointmentId = null;

    public ?string $reason = null;

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
    }

    public function openView(int $appointmentId): void
    {
        $this->selectedAppointmentId = $appointmentId;
        $this->showViewModal = true;
    }

    public function openCancel(int $appointmentId): void
    {
        $this->selectedAppointmentId = $appointmentId;
        $this->reason = null;
        $this->showCancelModal = true;
    }

    public function cancel(AppointmentService $appointmentService): void
    {
        $validated = $this->validateWithFormRequest(CancelAppointmentRequest::class);

        if ($this->selectedAppointmentId === null) {
            return;
        }

        $appointment = Appointment::query()->findOrFail($this->selectedAppointmentId);

        if ($appointment->status === AppointmentStatus::Cancelled) {
            Flux::toast(variant: 'warning', text: 'این نوبت قبلاً لغو شده است.');

            return;
        }

        $appointmentService->cancel($appointment, $validated['reason'] ?? null);

        $this->showCancelModal = false;
        $this->selectedAppointmentId = null;

        Flux::toast(variant: 'success', text: 'نوبت لغو شد.');
    }

    public function complete(int $appointmentId, AppointmentService $appointmentService): void
    {
        $appointment = Appointment::query()->findOrFail($appointmentId);

        if ($appointment->status === AppointmentStatus::Completed) {
            Flux::toast(variant: 'warning', text: 'این نوبت قبلاً انجام شده است.');

            return;
        }

        $appointmentService->complete($appointment);

        Flux::toast(variant: 'success', text: 'نوبت به انجام‌شده تغییر کرد.');
    }

    /**
     * @return Collection<int, Appointment>
     */
    protected function appointmentsForFilter(AppointmentService $appointmentService): Collection
    {
        return match ($this->filter) {
            'today' => $appointmentService->getTodayAppointments(),
            'upcoming' => $appointmentService->getUpcomingAppointments(),
            default => $appointmentService->getAllAppointments(),
        };
    }

    public function render(AppointmentService $appointmentService): View
    {
        $selected = $this->selectedAppointmentId
            ? Appointment::query()->with(['customer', 'services'])->find($this->selectedAppointmentId)
            : null;

        return view('livewire.appointments.appointment-list', [
            'appointments' => $this->appointmentsForFilter($appointmentService),
            'selectedAppointment' => $selected,
        ]);
    }
}
