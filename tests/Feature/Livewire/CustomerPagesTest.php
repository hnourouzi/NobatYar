<?php

use App\Enums\AppointmentStatus;
use App\Livewire\Customers\CustomerDetail;
use App\Livewire\Customers\CustomerList;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Livewire\Livewire;

it('filters customers by name or phone', function () {
    $user = User::factory()->create();
    Customer::factory()->create(['name' => 'حسین کریمی', 'phone' => '09121112233']);
    Customer::factory()->create(['name' => 'محمد احمدی', 'phone' => '09129876543']);

    Livewire::actingAs($user)
        ->test(CustomerList::class)
        ->set('search', '0912111')
        ->assertSee('حسین کریمی')
        ->assertDontSee('محمد احمدی');
});

it('shows a customer history on the detail page', function () {
    $user = User::factory()->create();
    $customer = Customer::factory()->create(['name' => 'علی رضایی']);
    $service = Service::factory()->create(['title' => 'رنگ مو']);
    $appointment = Appointment::factory()->create([
        'customer_id' => $customer->id,
        'appointment_date' => now()->toDateString(),
        'status' => AppointmentStatus::Completed,
    ]);
    $appointment->services()->attach($service->id, [
        'price' => $service->price,
        'duration' => $service->duration,
    ]);

    Livewire::actingAs($user)
        ->test(CustomerDetail::class, ['customer' => $customer])
        ->assertSee('علی رضایی')
        ->assertSee('رنگ مو')
        ->assertSee('تکمیل شده');
});
