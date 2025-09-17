<?php
namespace App\Http\Requests;

use App\Models\EWaste;
use Illuminate\Foundation\Http\FormRequest;

class MetalCompositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "date"       => ["required", "date"],
            "company_id" => ["required"],
            "e_waste_id" => ["required"],
        ];
    }

    public function messages()
    {
        return [
            "date.required"       => __("form-requests.metal_composition.date.required"),
            "date.date"           => __("form-requests.metal_composition.date.date"),
            "e_waste_id.required" => __("form-requests.metal_composition.e_waste_id.required"),
            "company_id.required" => __("form-requests.metal_composition.company_id.required"),
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $aVData = $validator->getData();

            if (isset($aVData["e_waste_id"])) {
                $eWaste = EWaste::where("id", $aVData["e_waste_id"])->first();
                if (!$eWaste) {
                    $validator->errors()->add(
                        'e_waste_id', __("form-requests.metal_composition.e_waste_id.unknown"),
                    );
                }
            }

            if (isset($aVData["company_id"])) {
                $company = EWaste::where("id", $aVData["company_id"])->first();
                if (!$company) {
                    $validator->errors()->add(
                        'company_id', __("form-requests.metal_composition.company_id.unknown"),
                    );
                }
            }

        });
    }
}
