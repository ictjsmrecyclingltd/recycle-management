<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MetalCompositionItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "quantity" => ["required", "numeric"],
            "weight"   => ["required", "numeric"],
        ];
    }

    public function messages()
    {
        return [
            "quantity.required"       => __("form-requests.metal_composition_item.quantity.required"),
            "quantity.numeric"       => __("form-requests.metal_composition_item.quantity.numeric"),
            "weight.required"       => __("form-requests.metal_composition_item.weight.required"),
            "weight.numeric"       => __("form-requests.metal_composition_item.weight.numeric"),
        ];
    }
}
