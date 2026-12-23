<?php

namespace App\Services;

use App\DTOs\Services\ServiceData;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

/**
 * CRUD operations for barber services.
 */
class ServiceService
{
    /**
     * @return Collection<int, Service>
     */
    public function all(): Collection
    {
        return Service::query()
            ->orderBy('title')
            ->get();
    }

    /**
     * @return Collection<int, Service>
     */
    public function active(): Collection
    {
        return Service::query()
            ->active()
            ->orderBy('title')
            ->get();
    }

    public function create(ServiceData $data): Service
    {
        return Service::query()->create([
            'title' => $data->title,
            'price' => $data->price,
            'duration' => $data->duration,
            'is_active' => $data->isActive,
        ]);
    }

    public function update(Service $service, ServiceData $data): Service
    {
        $service->update([
            'title' => $data->title,
            'price' => $data->price,
            'duration' => $data->duration,
            'is_active' => $data->isActive,
        ]);

        return $service->fresh();
    }

    /**
     * Delete a service definition.
     */
    public function delete(Service $service): void
    {
        $service->delete();
    }
}
