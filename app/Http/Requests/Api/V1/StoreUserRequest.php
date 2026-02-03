<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;

class StoreUserRequest extends FormRequest
{
    // ON RETIRE TOUT middleware qui casse le JSON
    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }

    

   public function rules(): array
{
    return [
        'name'           => 'required|string|max:255',
        'email'          => 'required|email|unique:users,email',
        'phone'          => 'nullable|string|max:20|unique:users,phone',
        'password'       => 'required|string|min:6|confirmed',
        'is_prestataire' => 'sometimes|boolean',
    ];
}


    public function messages(): array
{
    return [
        'name.required'           => 'Le nom est obligatoire.',
        'email.required'          => 'L\'email est obligatoire.',
        'email.unique'            => 'Cet email est déjà utilisé.',
        'phone.unique'            => 'Ce numéro de téléphone est déjà utilisé.',
        'password.required'       => 'Le mot de passe est obligatoire.',
        'password.confirmed'      => 'La confirmation du mot de passe ne correspond pas.',
    ];
}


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