<?php

use App\Events\Appointments\AppointmentBooked;
use App\Livewire\Appointments\BookAppointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;

it('rejects booking without a service or time', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(BookAppointment::class)
        ->set('customer_name', 'علی رضایی')
        ->set('customer_phone', '09121234567')
        ->call('book')
        ->assertHasErrors(['service_ids', 'start_time']);
});

it('books an appointment and updates an existing customer by phone', function () {
    Event::fake([AppointmentBooked::class]);

    $user = User::factory()->create();
    $customer = Customer::factory()->create([
        'name' => 'نام قدیمی',
        'phone' => '09121234567',
    ]);
    $service = Service::factory()->create([
        'title' => 'کوتاهی مو',
        'duration' => 30,
        'is_active' => true,
    ]);

    Livewire::actingAs($user)
        ->test(BookAppointment::class)
        ->set('customer_name', 'علی رضایی')
        ->set('customer_phone', '09121234567')
        ->call('toggleService', $service->id)
        ->set('appointment_date', now()->toDateString())
        ->set('start_time', '09:00')
        ->call('book')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    expect(Customer::query()->count())->toBe(1)
        ->and($customer->fresh()->name)->toBe('علی رضایی');

    $this->assertDatabaseHas('appointments', [
        'customer_id' => $customer->id,
        'start_time' => '09:00:00',
    ]);
});
