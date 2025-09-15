<?php
namespace App\Http\Requests;

use App\Models\Company;
use App\Models\MetalComposition;
use Illuminate\Foundation\Http\FormRequest;

class MetalCompositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            "name"        => ["required", "string", "max:200"],
            "company_id"  => ["required"],

            "description" => ["nullable"],
            "weight"      => ["nullable", "min:0"],
            "lot_number"  => ["nullable"],
        ];
    }

    public function messages()
    {
        return [
            "name.required"       => __("form-requests.metal_composition.name.required"),
            "name.string"         => __("form-requests.metal_composition.name.string"),
            "name.max"            => __("form-requests.metal_composition.name.max"),

            'company_id.required' => __("form-requests.metal_composition.company_id.required"),

            "weight.min"          => __("form-requests.metal_composition.weight.min"),
        ];
    }

    public function withValidator($validator)
    {
        $record = MetalComposition::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($record) {
            $aVData = $validator->getData();

            if (isset($aVData["name"])) {
                $sameCount = MetalComposition::where("name", $aVData["name"]);
                if ($record) {
                    $sameCount = $sameCount->where("id", "!=", $record->id);
                }
                if (isset($aVData["has_parent"])) {
                    $sameCount = $sameCount->where("parent_id", $aVData["parent_id"]);
                }

                $sameCount = $sameCount->count();
                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'name', __("form-requests.metal_composition.name.unique"),
                    );
                }
            }

            if (isset($aVData["company_id"])) {
                $company = Company::where("id", $aVData["company_id"])->where("is_active", true)->first();
                if (! $company) {
                    $validator->errors()->add(
                        'company_id', __("form-requests.metal_composition.company_id.exit"),
                    );
                }
            }

        });
    }
}
