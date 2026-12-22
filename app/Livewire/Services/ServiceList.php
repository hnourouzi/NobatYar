<?php

namespace App\Livewire\Services;

use App\Services\ServiceService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('خدمات')]
class ServiceList extends Component
{
    public function render(ServiceService $serviceService): View
    {
        return view('livewire.services.service-list', [
            'services' => $serviceService->all(),
        ]);
    }
}
