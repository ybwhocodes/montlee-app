<?php

namespace App\Http\Requests\Batch;

use App\Enums\BatchStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code'       => ['nullable', 'string', 'max:100', Rule::unique('batches')],
            'name'       => ['required', 'string', 'max:150'],
            'seed_date'  => ['required', 'date'],
            'total_seed' => ['required', 'integer', 'min:1'],
            'fish_type'  => ['nullable', 'string', 'max:100'],
            'seed_size'  => ['nullable', 'string', 'max:50'],
            'supplier'   => ['nullable', 'string', 'max:150'],
            'seed_price' => ['nullable', 'numeric', 'min:0'],
            'status'     => ['required', Rule::in(array_column(BatchStatusEnum::cases(), 'value'))],
            'notes'      => ['nullable', 'string'],
            'pond_ids'   => ['nullable', 'array'],
            'pond_ids.*' => ['integer', 'exists:ponds,id'],
            'seed_qty'   => ['nullable', 'array'],
            'seed_qty.*' => ['integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique'        => 'Kode batch sudah digunakan.',
            'total_seed.min'     => 'Jumlah bibit minimal 1.',
            'pond_ids.*.exists'  => 'Kolam tidak ditemukan.',
        ];
    }
}
