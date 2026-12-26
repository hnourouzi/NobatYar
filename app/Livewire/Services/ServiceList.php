<?php

namespace App\Livewire\Services;

use App\Concerns\ValidatesWithFormRequest;
use App\DTOs\Services\ServiceData;
use App\Http\Requests\Services\ServiceRequest;
use App\Models\Service;
use App\Services\ServiceService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('خدمات')]
class ServiceList extends Component
{
    use ValidatesWithFormRequest;

    public bool $showFormModal = false;

    public bool $showDeleteModal = false;

    public ?int $editingId = null;

    public ?int $deletingId = null;

    public string $title = '';

    public string $price = '';

    public int $duration = 30;

    public bool $is_active = true;

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEdit(int $serviceId): void
    {
        $service = Service::query()->findOrFail($serviceId);

        $this->editingId = $service->id;
        $this->title = $service->title;
        $this->price = (string) $service->price;
        $this->duration = $service->duration;
        $this->is_active = $service->is_active;
        $this->showFormModal = true;
    }

    public function closeForm(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function save(ServiceService $serviceService): void
    {
        $validated = $this->validateWithFormRequest(ServiceRequest::class);
        $validated['is_active'] = $this->editingId !== null ? $this->is_active : true;
        $data = ServiceData::from($validated);

        if ($this->editingId !== null) {
            $service = Service::query()->findOrFail($this->editingId);
            $serviceService->update($service, $data);
            session()->flash('success', 'خدمت به‌روزرسانی شد.');
        } else {
            $serviceService->create($data);
            session()->flash('success', 'خدمت ایجاد شد.');
        }

        $this->closeForm();
    }

    public function confirmDelete(int $serviceId): void
    {
        $this->deletingId = $serviceId;
        $this->showDeleteModal = true;
    }

    public function closeDelete(): void
    {
        $this->showDeleteModal = false;
        $this->deletingId = null;
    }

    public function delete(ServiceService $serviceService): void
    {
        if ($this->deletingId === null) {
            return;
        }

        $service = Service::query()->findOrFail($this->deletingId);
        $serviceService->delete($service);

        $this->closeDelete();
        session()->flash('success', 'خدمت حذف شد.');
    }

    public function render(ServiceService $serviceService): View
    {
        return view('livewire.services.service-list', [
            'services' => $serviceService->all(),
        ]);
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->title = '';
        $this->price = '';
        $this->duration = 30;
        $this->is_active = true;
    }
}
