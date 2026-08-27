<?php

namespace App\Http\Requests\Pond;

use App\Enums\PondStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePondRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pondId = $this->route('pond');

        return [
            'code' => ['required', 'string', 'max:50', Rule::unique('ponds')->ignore($pondId)],
            'name' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'size' => ['nullable', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1'],
            'pond_type' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(array_column(PondStatusEnum::cases(), 'value'))],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Kode kolam sudah digunakan.',
            'capacity.min' => 'Kapasitas minimal 1.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
