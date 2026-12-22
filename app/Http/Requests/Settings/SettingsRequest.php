<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'appointment_gap_minutes' => ['required', 'integer', 'min:0', 'max:120'],
            'working_start_time' => ['required', 'date_format:H:i'],
            'working_end_time' => ['required', 'date_format:H:i', 'after:working_start_time'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'appointment_gap_minutes' => 'فاصله بین نوبت‌ها',
            'working_start_time' => 'شروع کار',
            'working_end_time' => 'پایان کار',
        ];
    }
}
