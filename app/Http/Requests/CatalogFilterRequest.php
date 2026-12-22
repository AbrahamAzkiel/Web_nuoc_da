<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CatalogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'price' => ['sometimes', 'nullable', 'regex:/^\d{1,10}(?:\.\d{1,2})?_\d{1,10}(?:\.\d{1,2})?$/'],
            'min_price' => ['sometimes', 'nullable', 'regex:/^\d{1,10}(?:\.\d{1,2})?$/'],
            'max_price' => ['sometimes', 'nullable', 'regex:/^\d{1,10}(?:\.\d{1,2})?$/'],
            'sort' => ['sometimes', 'nullable', 'in:price_asc,price_desc,newest,oldest'],
            'featured' => ['sometimes', 'boolean'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $range = $this->input('price');

                if (is_string($range) && preg_match('/^(\d{1,10}(?:\.\d{1,2})?)_(\d{1,10}(?:\.\d{1,2})?)$/', $range, $matches)) {
                    if ((float) $matches[1] > (float) $matches[2]) {
                        $validator->errors()->add('price', 'The minimum price must not exceed the maximum price.');
                    }
                }

                $minimum = $this->input('min_price');
                $maximum = $this->input('max_price');

                if (is_string($minimum) && is_string($maximum) && (float) $minimum > (float) $maximum) {
                    $validator->errors()->add('min_price', 'The minimum price must not exceed the maximum price.');
                }
            },
        ];
    }
}
