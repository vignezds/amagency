<?php

namespace App\Http\Requests;

use App\Models\Shop;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShopProductRequest extends FormRequest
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
        $shop = $this->route('shop');

        return [
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
                Rule::unique('shop_products', 'product_id')
                    ->where(fn ($query) => $query->where('shop_id', $shop instanceof Shop ? $shop->id : null)),
            ],
            'quantity_type_id' => ['required', 'integer', 'exists:quantity_types,id'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_available' => ['sometimes', 'boolean'],
        ];
    }
}
