<?php

namespace App\Http\Requests\Batch;

use App\Enums\BatchStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $batchId = $this->route('batch');

        return [
            'code'       => ['nullable', 'string', 'max:100', Rule::unique('batches')->ignore($batchId)],
            'name'       => ['required', 'string', 'max:150'],
            'seed_date'  => ['required', 'date'],
            'total_seed' => ['required', 'integer', 'min:1'],
            'fish_type'  => ['nullable', 'string', 'max:100'],
            'seed_size'  => ['nullable', 'string', 'max:50'],
            'supplier'   => ['nullable', 'string', 'max:150'],
            'seed_price' => ['nullable', 'numeric', 'min:0'],
            'status'     => ['required', Rule::in(array_column(BatchStatusEnum::cases(), 'value'))],
            'notes'      => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique'    => 'Kode batch sudah digunakan.',
            'total_seed.min' => 'Jumlah bibit minimal 1.',
        ];
    }
}
