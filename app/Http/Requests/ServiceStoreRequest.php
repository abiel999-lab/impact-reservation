<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'name' => 'required|string|max:160',
            'category' => 'required|string|max:120',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
