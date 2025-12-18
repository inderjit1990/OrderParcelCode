<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class updateOrderFormRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_id'=>'required|numeric',
            'name'=>'required|string|',
            // Rule::unique('orders')->ignore(auth()->id()),
            'amount'=>'required|numeric'
        ];
    }

      protected function failedValidation(Validator $validator)
    {
         throw new HttpResponseException(response()->json([
            'errors'   => $validator->errors(),
            ], 422));
    }
}
