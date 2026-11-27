<?php

namespace App\Http\Requests;

use App\Models\QuantityType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateQuantityTypeRequest extends FormRequest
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
        $quantityType = $this->route('quantity_type');

        return [
            'quantity_type_name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('quantity_types', 'quantity_type_name')
                    ->ignore($quantityType instanceof QuantityType ? $quantityType->id : null),
            ],
            'abbreviation' => ['nullable', 'string', 'max:15'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
