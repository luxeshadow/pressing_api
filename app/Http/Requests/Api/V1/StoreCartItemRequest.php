<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreCartItemRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
           
            'service_id' => ['required', 'exists:services,id'],
            'mode' => ['required', 'in:kilo,items'],
            'kilo' => ['nullable', 'integer', 'min:1'],
            'price_per_kilo' => ['nullable', 'integer', 'min:0'],
            'items' => ['nullable', 'array'],
            'items.*' => ['integer', 'min:1'],
        ];
    }

    /**
     * Personnaliser les messages d'erreur
     */
    public function messages(): array
    {
        return [
    
            'service_id.required' => 'Le service est requis.',
            'service_id.exists' => 'Le service sélectionné n’existe pas.',
            'mode.required' => 'Le mode est requis.',
            'mode.in' => 'Le mode doit être soit "kilo" soit "items".',
            'kilo.integer' => 'Le champ kilo doit être un entier.',
            'kilo.min' => 'Le champ kilo doit être au moins 1.',
            'price_per_kilo.integer' => 'Le prix par kilo doit être un entier.',
            'price_per_kilo.min' => 'Le prix par kilo doit être au moins 0.',
            'items.array' => 'Le champ items doit être un tableau.',
            'items.*.integer' => 'Chaque quantité doit être un entier.',
            'items.*.min' => 'Chaque quantité doit être au moins 1.',
        ];
    }

    /**
     * Retourner JSON en cas d'échec de validation
     */
    protected function failedValidation(Validator $validator)
    {
        $firstError = $validator->errors()->first(); 

        throw new HttpResponseException(response()->json([
            'status'  => 'error',
            'message' => $firstError,
            'errors'  => $validator->errors()
        ], 422));
    }
}
