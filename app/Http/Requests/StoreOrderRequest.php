<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name'      => 'required|max:255',
            'customer_phone'     => 'required|max:20',
            'items'              => 'required|array|min:1',
            'items.*.figure_id'  => 'required|integer|exists:figures,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ];
    }
}
