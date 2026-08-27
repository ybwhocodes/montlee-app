<?php

namespace App\Http\Requests\Feeding;

use App\Enums\FeedingSessionEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFeedingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'batch_id'     => ['required', 'integer', 'exists:batches,id'],
            'pond_id'      => ['required', 'integer', 'exists:ponds,id'],
            'feeding_date' => ['required', 'date'],
            'feeding_time' => ['required', 'date_format:H:i'],
            'session'      => [
                'required',
                Rule::in(array_column(FeedingSessionEnum::cases(), 'value')),
                Rule::unique('feedings')->where(fn ($query) => $query
                    ->where('batch_id', $this->input('batch_id'))
                    ->where('pond_id', $this->input('pond_id'))
                    ->whereDate('feeding_date', $this->input('feeding_date'))),
            ],
            'feed_qty_kg'  => ['required', 'numeric', 'min:0.01'],
            'photo'        => ['nullable', 'image', 'max:5120'],
            'latitude'     => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'    => ['nullable', 'numeric', 'between:-180,180'],
            'notes'        => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'session.unique'  => 'Feeding pada sesi ini sudah tercatat.',
            'feed_qty_kg.min' => 'Jumlah pakan wajib lebih besar dari 0.',
        ];
    }
}
