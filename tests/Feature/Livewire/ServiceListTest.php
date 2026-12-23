<?php

use App\Livewire\Services\ServiceList;
use App\Models\Service;
use App\Models\User;
use Livewire\Livewire;

it('creates a service from the modal form', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ServiceList::class)
        ->call('openCreate')
        ->set('title', 'اصلاح سر')
        ->set('price', '150000')
        ->set('duration', 30)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('services', [
        'title' => 'اصلاح سر',
        'duration' => 30,
    ]);
});

it('deletes a service after confirmation', function () {
    $user = User::factory()->create();
    $service = Service::factory()->create(['title' => 'رنگ مو']);

    Livewire::actingAs($user)
        ->test(ServiceList::class)
        ->call('confirmDelete', $service->id)
        ->call('delete');

    $this->assertModelMissing($service);
});
