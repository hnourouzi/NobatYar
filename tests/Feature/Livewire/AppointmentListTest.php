<?php

use App\Enums\AppointmentStatus;
use App\Events\Appointments\AppointmentCancelled;
use App\Livewire\Appointments\AppointmentList;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;

it('lists appointments for the selected day', function () {
    $user = User::factory()->create();
    $customer = Customer::factory()->create(['name' => 'محمد احمدی']);
    $service = Service::factory()->create(['title' => 'اصلاح ریش']);

    $appointment = Appointment::factory()->create([
        'customer_id' => $customer->id,
        'appointment_date' => now()->toDateString(),
        'start_time' => '10:00:00',
        'end_time' => '10:20:00',
        'status' => AppointmentStatus::Pending,
    ]);
    $appointment->services()->attach($service->id, [
        'price' => $service->price,
        'duration' => $service->duration,
    ]);

    Livewire::actingAs($user)
        ->test(AppointmentList::class)
        ->assertSee('محمد احمدی')
        ->assertSee('اصلاح ریش');
});

it('cancels an appointment after confirmation', function () {
    Event::fake([AppointmentCancelled::class]);

    $user = User::factory()->create();
    $appointment = Appointment::factory()->create([
        'status' => AppointmentStatus::Pending,
        'appointment_date' => now()->toDateString(),
    ]);

    Livewire::actingAs($user)
        ->test(AppointmentList::class)
        ->call('openCancel', $appointment->id)
        ->set('reason', 'مشتری نیامد')
        ->call('cancel')
        ->assertHasNoErrors();

    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Cancelled);
});
