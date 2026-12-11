<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $customer_id
 * @property Carbon $appointment_date
 * @property string $start_time
 * @property string $end_time
 * @property string $total_price
 * @property int $total_duration
 * @property AppointmentStatus $status
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Customer $customer
 * @property-read Collection<int, Service> $services
 * @property-read Collection<int, AppointmentService> $appointmentServices
 */
#[Fillable([
    'customer_id',
    'appointment_date',
    'start_time',
    'end_time',
    'total_price',
    'total_duration',
    'status',
    'notes',
])]
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => AppointmentStatus::Pending->value,
    ];

    /**
     * Get the customer for this appointment.
     *
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get services booked for this appointment.
     *
     * @return BelongsToMany<Service, $this, AppointmentService, 'pivot'>
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'appointment_service')
            ->using(AppointmentService::class)
            ->withPivot(['price', 'duration'])
            ->withTimestamps();
    }

    /**
     * Get pivot rows for this appointment.
     *
     * @return HasMany<AppointmentService, $this>
     */
    public function appointmentServices(): HasMany
    {
        return $this->hasMany(AppointmentService::class);
    }

    /**
     * Scope a query to upcoming appointments.
     *
     * @param  Builder<Appointment>  $query
     * @return Builder<Appointment>
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('appointment_date', '>=', now());
    }

    /**
     * Scope a query to appointments scheduled for today.
     *
     * @param  Builder<Appointment>  $query
     * @return Builder<Appointment>
     */
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('appointment_date', now());
    }

    /**
     * Scope a query to appointments with a given status.
     *
     * @param  Builder<Appointment>  $query
     * @return Builder<Appointment>
     */
    public function scopeByStatus(Builder $query, AppointmentStatus $status): Builder
    {
        return $query->where('status', $status->value);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'total_price' => 'decimal:2',
            'total_duration' => 'integer',
            'status' => AppointmentStatus::class,
        ];
    }
}
