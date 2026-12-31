<?php

namespace App\Services;

use App\Actions\Appointments\CalculateAppointmentTotals;
use App\Actions\Appointments\CheckTimeConflict;
use App\Actions\Appointments\CheckWorkingHours;
use App\DTOs\Appointments\BookAppointmentData;
use App\DTOs\Appointments\UpdateAppointmentData;
use App\Enums\AppointmentStatus;
use App\Events\Appointments\AppointmentBooked;
use App\Events\Appointments\AppointmentCancelled;
use App\Events\Appointments\AppointmentCompleted;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Orchestrates appointment booking, updates, and queries.
 */
class AppointmentService
{
    public function __construct(
        private CustomerService $customerService,
        private SettingService $settingService,
        private CalculateAppointmentTotals $calculateTotals,
        private CheckTimeConflict $checkTimeConflict,
        private CheckWorkingHours $checkWorkingHours,
    ) {}

    /**
     * Book a new appointment from the given data.
     */
    public function book(BookAppointmentData $data): Appointment
    {
        return DB::transaction(function () use ($data) {
            $customer = $data->customerId
                ? Customer::query()->findOrFail($data->customerId)
                : $this->customerService->findOrCreate(
                    name: (string) $data->customerName,
                    phone: (string) $data->customerPhone,
                );

            $totals = $this->calculateTotals->handle($data->serviceIds);

            $this->checkWorkingHours->handle(
                startTime: $data->startTime,
                duration: $totals['duration'],
                date: $data->appointmentDate,
            );

            $hasConflict = $this->checkTimeConflict->handle(
                date: $data->appointmentDate,
                startTime: $data->startTime,
                duration: $totals['duration'],
                gapMinutes: $this->settingService->getGapMinutes(),
            );

            if ($hasConflict) {
                throw new \RuntimeException('بازه زمانی انتخاب‌شده با نوبت دیگری تداخل دارد.');
            }

            $start = Carbon::parse("{$data->appointmentDate} {$data->startTime}");
            $end = $start->copy()->addMinutes($totals['duration']);

            $appointment = Appointment::query()->create([
                'customer_id' => $customer->id,
                'appointment_date' => $data->appointmentDate,
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'total_price' => $totals['price'],
                'total_duration' => $totals['duration'],
                'status' => AppointmentStatus::Pending,
                'notes' => $data->notes,
            ]);

            $services = Service::query()
                ->whereIn('id', $data->serviceIds)
                ->get();

            $syncData = $services->mapWithKeys(fn ($service) => [
                $service->id => [
                    'price' => $service->price,
                    'duration' => $service->duration,
                ],
            ])->all();

            $appointment->services()->sync($syncData);

            AppointmentBooked::dispatch($appointment);

            return $appointment->load(['customer', 'services']);
        });
    }

    /**
     * Update an existing appointment.
     */
    public function update(Appointment $appointment, UpdateAppointmentData $data): Appointment
    {
        return DB::transaction(function () use ($appointment, $data) {
            $totals = $this->calculateTotals->handle($data->serviceIds);

            $this->checkWorkingHours->handle(
                startTime: $data->startTime,
                duration: $totals['duration'],
                date: $data->appointmentDate,
            );
            
            $hasConflict = $this->checkTimeConflict->handle(
                date: (string) $data->appointmentDate,
                startTime: (string) $data->startTime,
                duration: $totals['duration'],
                gapMinutes: $this->settingService->getGapMinutes(),
                excludeAppointmentId: $appointment->id,
            );

            if ($hasConflict) {
                throw new \RuntimeException('بازه زمانی انتخاب‌شده با نوبت دیگری تداخل دارد.');
            }

            $start = Carbon::parse("{$data->appointmentDate} {$data->startTime}");
            $end = $start->copy()->addMinutes($totals['duration']);

            $appointment->update([
                'appointment_date' => $data->appointmentDate,
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'total_price' => $totals['price'],
                'total_duration' => $totals['duration'],
                'notes' => $data->notes,
            ]);

            $services = Service::query()
                ->whereIn('id', $data->serviceIds)
                ->get();

            $syncData = $services->mapWithKeys(fn ($service) => [
                $service->id => [
                    'price' => $service->price,
                    'duration' => $service->duration,
                ],
            ])->all();

            $appointment->services()->sync($syncData);

            return $appointment->fresh(['customer', 'services']);
        });
    }

    /**
     * Cancel an appointment with an optional reason stored on the record.
     */
    public function cancel(Appointment $appointment, ?string $reason = null): void
    {
        $appointment->update([
            'status' => AppointmentStatus::Cancelled,
            'notes' => $reason ? trim(($appointment->notes ?? '')."\nلغو: ".$reason) : $appointment->notes,
        ]);

        AppointmentCancelled::dispatch($appointment);
    }

    /**
     * Mark an appointment as completed.
     */
    public function complete(Appointment $appointment): void
    {
        $appointment->update([
            'status' => AppointmentStatus::Completed,
        ]);

        AppointmentCompleted::dispatch($appointment);
    }

    /**
     * Get available time slots for a date and required duration.
     *
     * @return array<int, string>
     */
    public function getAvailableSlots(string $date, int $duration): array
    {
        $workingHours = $this->settingService->getWorkingHours();
        $gap = $this->settingService->getGapMinutes();

        $start = Carbon::parse("{$date} {$workingHours['start']}");
        $endOfDay = Carbon::parse("{$date} {$workingHours['end']}");

        $slots = [];
        $current = $start->copy();

        while ($current->copy()->addMinutes($duration)->lte($endOfDay)) {
            $hasConflict = $this->checkTimeConflict->handle(
                date: $date,
                startTime: $current->format('H:i'),
                duration: $duration,
                gapMinutes: $gap,
            );

            if (! $hasConflict) {
                $slots[] = $current->format('H:i');
            }

            $current->addMinutes(30);
        }

        return $slots;
    }

    /**
     * Get available slots for the given services on a date.
     *
     * @param  array<int>  $serviceIds
     * @return array<int, string>
     */
    public function getAvailableSlotsForServices(string $date, array $serviceIds): array
    {
        $totals = $this->calculateTotals->handle($serviceIds);

        if ($totals['duration'] <= 0) {
            return [];
        }

        return $this->getAvailableSlots($date, $totals['duration']);
    }

    /**
     * Get upcoming appointments ordered by date and time.
     *
     * @return Collection<int, Appointment>
     */
    public function getUpcomingAppointments(): Collection
    {
        return Appointment::query()
            ->with(['customer', 'services'])
            ->upcoming()
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get appointments scheduled for today.
     *
     * @return Collection<int, Appointment>
     */
    public function getTodayAppointments(): Collection
    {
        return Appointment::query()
            ->with(['customer', 'services'])
            ->today()
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get all appointments ordered by date and time (newest first).
     *
     * @return Collection<int, Appointment>
     */
    public function getAllAppointments(): Collection
    {
        return Appointment::query()
            ->with(['customer', 'services'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->get();
    }

    /**
     * Get appointments for a single calendar date.
     *
     * @return Collection<int, Appointment>
     */
    public function getAppointmentsForDate(string $date): Collection
    {
        return Appointment::query()
            ->with(['customer', 'services'])
            ->whereDate('appointment_date', $date)
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get appointments in an inclusive date range.
     *
     * @return Collection<int, Appointment>
     */
    public function getAppointmentsBetween(string $startDate, string $endDate): Collection
    {
        return Appointment::query()
            ->with(['customer', 'services'])
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get appointments for a day, Iranian week, or month around a selected date.
     *
     * @return Collection<int, Appointment>
     */
    public function getAppointmentsForPeriod(string $period, string $selectedDate): Collection
    {
        $date = Carbon::parse($selectedDate);

        return match ($period) {
            'week' => $this->getAppointmentsBetween(
                $this->iranianWeekStart($date)->toDateString(),
                $this->iranianWeekStart($date)->addDays(6)->toDateString(),
            ),
            'month' => $this->getAppointmentsBetween(
                $date->startOfMonth()->toDateString(),
                $date->endOfMonth()->toDateString(),
            ),
            default => $this->getAppointmentsForDate($date->toDateString()),
        };
    }

    /**
     * Get the next upcoming appointment that is not cancelled or completed.
     */
    public function getNextUpcomingAppointment(): ?Appointment
    {
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        return Appointment::query()
            ->with(['customer', 'services'])
            ->whereNotIn('status', [
                AppointmentStatus::Cancelled,
                AppointmentStatus::Completed,
            ])
            ->where(function ($query) use ($today, $nowTime): void {
                $query
                    ->where('appointment_date', '>', $today)
                    ->orWhere(function ($inner) use ($today, $nowTime): void {
                        $inner
                            ->whereDate('appointment_date', $today)
                            ->where('start_time', '>=', $nowTime);
                    });
            })
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->first();
    }

    private function iranianWeekStart(Carbon $date): Carbon
    {
        $offset = ($date->dayOfWeek + 1) % 7;

        return $date->copy()->subDays($offset)->startOfDay();
    }
}
