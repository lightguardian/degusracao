<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'food_id' => ['required', 'exists:foods,id'],
            'pet_ids' => ['required', 'array'],
            'pet_ids.*' => [Rule::exists('pets', 'id')->where('user_id', $this->user()->id)], // prevenir que um usuario troque o id do pet no devtools
            'stars' => ['required', 'integer', 'between:1,5'], // 'min:1', 'max:5', 
            'price' => ['nullable', 'decimal:0,2'],
            'note' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'food_id' => 'comida',
            'pet_ids' => 'pets',
            'pet_ids.*' => 'pet',
            'stars' => 'estrelas',
            'price' => 'preço',
            'note' => 'observação',
        ];
    }

    public function messages(): array
    {
        return [
            'pet_ids.required' => 'Marque pelo menos um pet.',
            'price.decimal' => 'Informe o preço com no máximo 2 casas decimais, como 12,32.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('price')) {
            $this->merge([
                'price' => str_replace(',', '.', $this->price), // trocar virgula por ponto pra salvar
            ]);
        }
    }
}
