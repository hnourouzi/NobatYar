<?php

namespace App\Concerns;

use Illuminate\Foundation\Http\FormRequest;

trait ValidatesWithFormRequest
{
    /**
     * @param  class-string<FormRequest>  $formRequestClass
     * @return array<string, mixed>
     */
    protected function validateWithFormRequest(string $formRequestClass): array
    {
        /** @var FormRequest $formRequest */
        $formRequest = app($formRequestClass);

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
