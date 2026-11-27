<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateShopCatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mappings' => ['required', 'array', 'min:1'],
            'mappings.*.quantity_type_id' => ['required', 'integer', 'exists:quantity_types,id'],
            'mappings.*.price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'mappings.*.sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'mappings.*.is_available' => ['sometimes', 'boolean'],
        ];
    }
}
