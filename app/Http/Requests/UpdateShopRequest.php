<?php

namespace App\Http\Requests;

use App\Enums\CatalogMode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShopRequest extends FormRequest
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
            'shop_name' => ['required', 'string', 'max:150'],
            'owner_name' => ['nullable', 'string', 'max:150'],
            'mobile_number' => ['nullable', 'string', 'max:20'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'catalog_mode' => ['required', Rule::enum(CatalogMode::class)],
            'default_quantity_type_id' => [
                'nullable',
                'integer',
                'exists:quantity_types,id',
                Rule::requiredIf(fn () => $this->input('catalog_mode') === CatalogMode::All->value),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
