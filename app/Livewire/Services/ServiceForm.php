<?php

namespace App\Livewire\Services;

use App\Concerns\ValidatesWithFormRequest;
use App\DTOs\Services\ServiceData;
use App\Http\Requests\Services\ServiceRequest;
use App\Models\Service;
use App\Services\ServiceService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('خدمت')]
class ServiceForm extends Component
{
    use ValidatesWithFormRequest;

    public ?Service $service = null;

    public string $title = '';

    public string $price = '';

    public int $duration = 30;

    public bool $is_active = true;

    public function mount(?Service $service = null): void
    {
        $this->service = $service;

        if ($service) {
            $this->title = $service->title;
            $this->price = (string) $service->price;
            $this->duration = $service->duration;
            $this->is_active = $service->is_active;
        }
    }

    public function save(ServiceService $serviceService): void
    {
        $validated = $this->validateWithFormRequest(ServiceRequest::class);
        $data = ServiceData::from($validated);

        if ($this->service) {
            $serviceService->update($this->service, $data);
            Flux::toast(variant: 'success', text: 'خدمت به‌روزرسانی شد.');
        } else {
            $serviceService->create($data);
            Flux::toast(variant: 'success', text: 'خدمت ایجاد شد.');
        }

        $this->redirectRoute('services.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.services.service-form');
    }
}
