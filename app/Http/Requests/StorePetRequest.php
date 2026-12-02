<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePetRequest extends FormRequest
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
        $speciesId = $this->integer('species_id');

        return [
            // https://laravel.com/framework/docs/validation#rule-required-without
            'species_id' => [
                'nullable',
                'required_without:custom_species',
                'integer',
                'exists:species,id',
                'prohibits:custom_species' // proihibits porque se tiver `specie_id` nao precisa de `custom_specie`
            ],
            'custom_species' => ['nullable', 'required_without:species_id', 'string','max:255'],

            'breed_id' => [
                'nullable',
                'required_without:custom_breed',
                'integer',
                'prohibits:custom_breed',
                Rule::exists('breeds', 'id')->where('species_id', $speciesId) // se existe um breed_id
            ],
            'custom_breed' => ['nullable', 'required_without:breed_id', 'string','max:255'],

            'name' => ['required', 'string', 'max:255'],
            'weight_g' => ['nullable', 'integer', 'min:1'],
            'height_cm' => ['nullable', 'integer', 'min:1'],
            'neutered' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'max:5120', 'mimes:jpg,jpeg,png,webp,gif,avif'],
        ];
    }

    public function attributes(): array
    {
        return [
            'species_id' => 'espécie',
            'custom_species' => 'espécie customizada',
            'breed_id' => 'raça',
            'custom_breed' => 'raça customizada',
            'weight_g' => 'peso',
            'height_cm' => 'altura',
            'neutered' => 'castrado',
            'photo' => 'foto',
        ];
    }


    protected function prepareForValidation() {}
}
