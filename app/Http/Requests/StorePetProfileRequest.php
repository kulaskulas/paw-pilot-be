<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\NoHtml;

class StorePetProfileRequest extends FormRequest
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
            'name' => ['required', 'string','max:50', new NoHtml()],
            'species' => ['required', 'string','max:20', new NoHtml()],
            'breed' => ['nullable', 'string','max:50', new NoHtml()],
            'gender' => ['required', 'string','max:10', new NoHtml()],
            'date_of_birth' => ['nullable', 'date'],
        ];
    }
}
