<?php

namespace App\Livewire;

use App\Services\AppointmentService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('داشبورد')]
class Dashboard extends Component
{
    /**
     * @return array{today: int, upcoming: int}
     */
    public function stats(AppointmentService $appointmentService): array
    {
        return [
            'today' => $appointmentService->getTodayAppointments()->count(),
            'upcoming' => $appointmentService->getUpcomingAppointments()->count(),
        ];
    }

    public function render(AppointmentService $appointmentService): View
    {
        return view('livewire.dashboard', [
            'todayAppointments' => $appointmentService->getTodayAppointments(),
            'stats' => $this->stats($appointmentService),
        ]);
    }
}
