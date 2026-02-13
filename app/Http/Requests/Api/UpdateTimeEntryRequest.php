<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTimeEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // timeEntry is scoped to the current user via route model binding (404 if not found).
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'clock_in' => ['sometimes', 'date'],
            'clock_out' => ['nullable', 'date'],
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Configure the validator so clock_out is only required to be after clock_in when both are present.
     */
    protected function withValidator(\Illuminate\Contracts\Validation\Validator $validator): void
    {
        $validator->sometimes('clock_out', ['after:clock_in'], function (): bool {
            return $this->filled('clock_in') && $this->filled('clock_out');
        });
    }
}
