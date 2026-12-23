<?php

namespace App\Livewire\Appointments;

use App\Concerns\ValidatesWithFormRequest;
use App\Enums\AppointmentStatus;
use App\Http\Requests\Appointments\CancelAppointmentRequest;
use App\Models\Appointment;
use App\Services\AppointmentService;
use App\Support\PersianDate;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('نوبت‌ها')]
class AppointmentList extends Component
{
    use ValidatesWithFormRequest;

    public string $period = 'day';

    public string $selectedDate = '';

    public bool $showCancelModal = false;

    public ?int $selectedAppointmentId = null;

    public ?string $reason = null;

    public function mount(): void
    {
        $this->selectedDate = now()->toDateString();
    }

    public function setPeriod(string $period): void
    {
        if (! in_array($period, ['day', 'week', 'month'], true)) {
            return;
        }

        $this->period = $period;
    }

    public function selectDate(string $date): void
    {
        $this->selectedDate = $date;
        $this->period = 'day';
    }

    public function previous(): void
    {
        $date = Carbon::parse($this->selectedDate);

        $this->selectedDate = $this->period === 'month'
            ? $date->subMonth()->toDateString()
            : $date->subDays(7)->toDateString();
    }

    public function next(): void
    {
        $date = Carbon::parse($this->selectedDate);

        $this->selectedDate = $this->period === 'month'
            ? $date->addMonth()->toDateString()
            : $date->addDays(7)->toDateString();
    }

    public function openCancel(int $appointmentId): void
    {
        $this->selectedAppointmentId = $appointmentId;
        $this->reason = null;
        $this->showCancelModal = true;
    }

    public function closeCancel(): void
    {
        $this->showCancelModal = false;
        $this->selectedAppointmentId = null;
        $this->reason = null;
    }

    public function cancel(AppointmentService $appointmentService): void
    {
        $this->validateWithFormRequest(CancelAppointmentRequest::class);

        if ($this->selectedAppointmentId === null) {
            return;
        }

        $appointment = Appointment::query()->findOrFail($this->selectedAppointmentId);

        if ($appointment->status === AppointmentStatus::Cancelled) {
            $this->closeCancel();

            return;
        }

        $appointmentService->cancel($appointment, $this->reason);

        $this->closeCancel();
        session()->flash('success', 'نوبت لغو شد.');
    }

    public function complete(int $appointmentId, AppointmentService $appointmentService): void
    {
        $appointment = Appointment::query()->findOrFail($appointmentId);

        if ($appointment->status === AppointmentStatus::Completed) {
            return;
        }

        $appointmentService->complete($appointment);

        session()->flash('success', 'نوبت به انجام‌شده تغییر کرد.');
    }

    public function render(AppointmentService $appointmentService): View
    {
        $weekStart = PersianDate::startOfWeek($this->selectedDate);
        $weekDays = collect(range(0, 6))->map(fn (int $offset) => $weekStart->copy()->addDays($offset));

        return view('livewire.appointments.appointment-list', [
            'appointments' => $appointmentService->getAppointmentsForPeriod($this->period, $this->selectedDate),
            'weekDays' => $weekDays,
            'monthLabel' => PersianDate::monthYear($this->selectedDate),
        ]);
    }
}
