<?php
namespace App\Http\Requests;

use App\Models\EWaste;
use Illuminate\Foundation\Http\FormRequest;

class EWasteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            "name"        => ["required", "string", "max:200"],

            "description" => ["nullable"],
            "weight"      => ["nullable", "min:0"],
            "lot_number"  => ["nullable"],
        ];
    }

    public function messages()
    {
        return [
            "name.required"       => __("form-requests.e_waste.name.required"),
            "name.string"         => __("form-requests.e_waste.name.string"),
            "name.max"            => __("form-requests.e_waste.name.max"),

            "weight.min"          => __("form-requests.e_waste.weight.min"),
        ];
    }

    public function withValidator($validator)
    {
        $record = EWaste::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($record) {
            $aVData = $validator->getData();

            if (isset($aVData["name"])) {
                $sameCount = EWaste::where("name", $aVData["name"]);
                if ($record) {
                    $sameCount = $sameCount->where("id", "!=", $record->id);
                }
                if (isset($aVData["has_parent"])) {
                    $sameCount = $sameCount->where("parent_id", $aVData["parent_id"]);
                }

                $sameCount = $sameCount->count();
                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'name', __("form-requests.e_waste.name.unique"),
                    );
                }
            }

        });
    }
}
