<?php

use App\Livewire\Appointments\AppointmentList;
use App\Livewire\Appointments\BookAppointment;
use App\Livewire\Customers\CustomerDetail;
use App\Livewire\Customers\CustomerList;
use App\Livewire\Dashboard;
use App\Livewire\Services\ServiceList;
use App\Livewire\Settings\SettingsForm;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::livewire('dashboard', Dashboard::class)->name('dashboard');
    Route::livewire('appointments', AppointmentList::class)->name('appointments.index');
    Route::livewire('appointments/book', BookAppointment::class)->name('appointments.book');
    Route::livewire('customers', CustomerList::class)->name('customers.index');
    Route::livewire('customers/{customer}', CustomerDetail::class)->name('customers.show');
    Route::livewire('services', ServiceList::class)->name('services.index');
    Route::livewire('settings/business', SettingsForm::class)->name('business.settings');
});

require __DIR__.'/settings.php';
