<?php

use App\Enums\AppointmentStatus;
use App\Livewire\Dashboard;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Livewire\Livewire;

it('shows todays appointments on the dashboard', function () {
    $user = User::factory()->create();
    $customer = Customer::factory()->create(['name' => 'علی رضایی']);
    $service = Service::factory()->create(['title' => 'اصلاح سر', 'is_active' => true]);

    $appointment = Appointment::factory()->create([
        'customer_id' => $customer->id,
        'appointment_date' => now()->toDateString(),
        'start_time' => '09:00:00',
        'end_time' => '09:30:00',
        'status' => AppointmentStatus::Pending,
    ]);
    $appointment->services()->attach($service->id, [
        'price' => $service->price,
        'duration' => $service->duration,
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->assertOk()
        ->assertSee('علی رضایی')
        ->assertSee('اصلاح سر')
        ->assertSee('نوبت‌های امروز');
});
