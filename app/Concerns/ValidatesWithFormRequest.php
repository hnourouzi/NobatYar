<?php

namespace App\Concerns;

use Illuminate\Foundation\Http\FormRequest;

trait ValidatesWithFormRequest
{
    /**
     * Validate this component's state using a Form Request's rules.
     *
     * The request is not resolved from the container so HTTP input is not validated instead of Livewire state.
     *
     * @param  class-string<FormRequest>  $formRequestClass
     * @return array<string, mixed>
     */
    protected function validateWithFormRequest(string $formRequestClass): array
    {
        /** @var FormRequest $formRequest */
        $formRequest = new $formRequestClass;

        if (! $formRequest->authorize()) {
            abort(403);
        }

        return $this->validate(
            $formRequest->rules(),
            $formRequest->messages(),
            $formRequest->attributes(),
        );
    }
}
