<?php

namespace App\Services;

use App\Actions\Appointments\CalculateAppointmentTotals;
use App\Actions\Appointments\CheckTimeConflict;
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
}
