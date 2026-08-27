<?php

namespace App\Http\Requests\Harvest;

use App\Enums\BatchStatusEnum;
use App\Models\BatchPond;
use Illuminate\Foundation\Http\FormRequest;

class StoreHarvestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'batch_id' => ['required', 'exists:batches,id', function ($attr, $value, $fail) {
                $batch = \App\Models\Batch::find($value);
                if (!$batch || !in_array($batch->status, [BatchStatusEnum::ACTIVE->value, BatchStatusEnum::HARVEST_PARTIAL->value])) {
                    $fail('Batch harus aktif atau dalam status panen sebagian.');
                }
                $exists = BatchPond::where('batch_id', $value)
                    ->where('pond_id', $this->pond_id)
                    ->where('status', '!=', 'COMPLETED')
                    ->exists();
                if (!$exists) {
                    $fail('Kolam harus terdaftar dalam batch dan belum dipanen.');
                }
            }],
            'pond_id' => ['required', 'exists:ponds,id'],
            'harvest_date' => ['required', 'date'],
            'harvest_qty_kg' => ['required', 'numeric', 'min:0.01'],
            'price_per_kg' => ['required', 'numeric', 'min:0'],
            'total_sales' => ['required', 'numeric', 'min:0'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'batch_id.required' => 'Batch wajib dipilih.',
            'batch_id.exists' => 'Batch tidak ditemukan.',
            'pond_id.required' => 'Kolam wajib dipilih.',
            'pond_id.exists' => 'Kolam tidak ditemukan.',
            'harvest_date.required' => 'Tanggal panen wajib diisi.',
            'harvest_qty_kg.required' => 'Berat panen wajib diisi.',
            'harvest_qty_kg.numeric' => 'Berat panen harus berupa angka.',
            'harvest_qty_kg.min' => 'Berat panen harus lebih dari 0.',
            'price_per_kg.required' => 'Harga per kg wajib diisi.',
            'price_per_kg.numeric' => 'Harga per kg harus berupa angka.',
            'price_per_kg.min' => 'Harga per kg minimal 0.',
            'total_sales.required' => 'Total penjualan wajib diisi.',
            'total_sales.numeric' => 'Total penjualan harus berupa angka.',
            'total_sales.min' => 'Total penjualan minimal 0.',
        ];
    }
}
