<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\StorePetRequest;

class UpdatePetRequest extends StorePetRequest // Herdei aqui pra utilizar as mesmas validacoes
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('pet'));
    }
}
