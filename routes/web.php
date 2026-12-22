<?php

use App\Livewire\Appointments\AppointmentList;
use App\Livewire\Appointments\BookAppointment;
use App\Livewire\Customers\CustomerList;
use App\Livewire\Dashboard;
use App\Livewire\Services\ServiceForm;
use App\Livewire\Services\ServiceList;
use App\Livewire\Settings\SettingsForm;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', Dashboard::class)->name('dashboard');
    Route::livewire('appointments', AppointmentList::class)->name('appointments.index');
    Route::livewire('appointments/book', BookAppointment::class)->name('appointments.book');
    Route::livewire('customers', CustomerList::class)->name('customers.index');
    Route::livewire('services', ServiceList::class)->name('services.index');
    Route::livewire('services/create', ServiceForm::class)->name('services.create');
    Route::livewire('services/{service}/edit', ServiceForm::class)->name('services.edit');
    Route::livewire('settings/business', SettingsForm::class)->name('business.settings');
});

require __DIR__.'/settings.php';
