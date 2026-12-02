<?php

namespace App\Http\Requests;

class UpdateReviewRequest extends StoreReviewRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('review'));
    }

    public function rules(): array
    {
        return [
            'stars' => ['required', 'integer', 'between:1,5'],
            'price' => ['nullable', 'decimal:0,2'],
            'note' => ['nullable', 'string'],
        ];
    }
}
