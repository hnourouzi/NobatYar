<?php

use App\Actions\Appointments\CheckTimeConflict;
use App\Enums\AppointmentStatus;
use App\Models\Appointment;

beforeEach(function () {
    $this->date = now()->addDays(3)->toDateString();
});

it('detects an overlap with an existing appointment', function () {
    Appointment::factory()->create([
        'appointment_date' => $this->date,
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => AppointmentStatus::Pending,
    ]);

    expect(app(CheckTimeConflict::class)->handle(
        date: $this->date,
        startTime: '10:15',
        duration: 30,
        gapMinutes: 0,
    ))->toBeTrue();
});

it('enforces the configured gap before an existing appointment', function () {
    Appointment::factory()->create([
        'appointment_date' => $this->date,
        'start_time' => '11:00:00',
        'end_time' => '11:30:00',
        'status' => AppointmentStatus::Pending,
    ]);

    expect(app(CheckTimeConflict::class)->handle(
        date: $this->date,
        startTime: '10:30',
        duration: 30,
        gapMinutes: 15,
    ))->toBeTrue();
});

it('enforces the configured gap after an existing appointment', function () {
    Appointment::factory()->create([
        'appointment_date' => $this->date,
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => AppointmentStatus::Pending,
    ]);

    expect(app(CheckTimeConflict::class)->handle(
        date: $this->date,
        startTime: '10:40',
        duration: 30,
        gapMinutes: 15,
    ))->toBeTrue();
});

it('allows a new appointment when the exact configured gap is respected', function () {
    Appointment::factory()->create([
        'appointment_date' => $this->date,
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => AppointmentStatus::Pending,
    ]);

    expect(app(CheckTimeConflict::class)->handle(
        date: $this->date,
        startTime: '10:45',
        duration: 30,
        gapMinutes: 15,
    ))->toBeFalse();
});

it('ignores cancelled appointments when checking conflicts', function () {
    Appointment::factory()->create([
        'appointment_date' => $this->date,
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => AppointmentStatus::Cancelled,
    ]);

    expect(app(CheckTimeConflict::class)->handle(
        date: $this->date,
        startTime: '10:15',
        duration: 30,
        gapMinutes: 15,
    ))->toBeFalse();
});

it('excludes the current appointment when checking an update', function () {
    $appointment = Appointment::factory()->create([
        'appointment_date' => $this->date,
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => AppointmentStatus::Pending,
    ]);

    expect(app(CheckTimeConflict::class)->handle(
        date: $this->date,
        startTime: '10:00',
        duration: 30,
        gapMinutes: 15,
        excludeAppointmentId: $appointment->id,
    ))->toBeFalse();
});
