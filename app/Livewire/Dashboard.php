<?php

namespace App\Livewire;

use App\Services\AppointmentService;
use App\Services\ServiceService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('داشبورد')]
class Dashboard extends Component
{
    public function render(AppointmentService $appointmentService, ServiceService $serviceService): View
    {
        $todayAppointments = $appointmentService->getTodayAppointments();

        return view('livewire.dashboard', [
            'todayAppointments' => $todayAppointments,
            'todayCount' => $todayAppointments->count(),
            'nextAppointment' => $appointmentService->getNextUpcomingAppointment(),
            'featuredService' => $serviceService->active()->first(),
        ]);
    }
}
