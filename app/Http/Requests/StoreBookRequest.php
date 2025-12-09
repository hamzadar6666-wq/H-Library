<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool//! the error is 403 forbbiden 
    {
        return true;//!allow all users to make this request
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array//! the error is 422 unprocessable entity
    {
        return [
         'ISBN'=>'required|string|size:13|unique:books,ISBN|regex:/^[0-9]{13}$/',//* its better to use regex with size to have more clear error message
         'title'=>'required|string|max:50',
         'price'=>'required|numeric|min:0|max:99.99',//* max is 4 digits including 2 decimal places
         'mortgage'=>'required|numeric|min:0|max:999.99',//* max is 5 digits including 2 decimal places
         'authorship_date '=>'nullable | string |min:1|max:50',//need regex for arabic chars and stuff
         'cover'=>'nullable|image' //nullabel because if it doesnt find it there will be error ,image to allow only image files
        ];
    }

    public function messages(): array
{
    return [
        // ISBN messages
        'ISBN.required' => 'The ISBN field is required.',
        'ISBN.string' => 'The ISBN must be a string.',
        'ISBN.size' => 'The ISBN must be exactly 13 characters.',
        'ISBN.unique' => 'This ISBN is already in use.',
        'ISBN.regex' => 'The ISBN must contain numbers only.',

        // Title messages
        'title.required' => 'The title field is required.',
        'title.string' => 'The title must be a string.',
        'title.max' => 'The title must not exceed 50 characters.',

        // Price messages
        'price.required' => 'The price field is required.',
        'price.numeric' => 'The price must be a number.',
        'price.min' => 'The price cannot be less than 0.',
        'price.max' => 'The price cannot exceed 99.99.',

        // Mortgage messages
        'mortgage.required' => 'The mortgage field is required.',
        'mortgage.numeric' => 'The mortgage must be a number.',
        'mortgage.min' => 'The mortgage cannot be less than 0.',
        'mortgage.max' => 'The mortgage cannot exceed 999.99.',

        // Authorship date messages
        'authorship_date.string' => 'The authorship date must be a string.',
        'authorship_date.min' => 'The authorship date must be at least 1 character.',
        'authorship_date.max' => 'The authorship date must not exceed 50 characters.',

        // Cover messages
        'cover.image' => 'The cover must be an image file.',
        
    ];
}

    public function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)//* override the failedValidation method to customize the response ,
    //* validator is an instance of the Validator class that contains the validation errors and other information related to the validation process.
    {
        $response = new \Illuminate\Http\JsonResponse([// create a new JsonResponse object to send as JSON response
            'status' => 'error',//add a status key with value error
            'errors' => $validator->errors()// add an errors key with the validation errors
        ], 422);// set the HTTP status code to 422 Unprocessable Entity

        throw new \Illuminate\Validation\ValidationException($validator, $response);// throw a ValidationException with the validator and the custom response
    }
}
//todo still there is two methods here 1-message() {to edit the error message } , 2-failedValidation() {} 
