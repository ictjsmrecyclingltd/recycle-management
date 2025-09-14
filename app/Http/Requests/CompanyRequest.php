<?php
namespace App\Http\Requests;

use App\Models\Company;
use App\Rules\MediaUrlMediaDimensionsRule;
use App\Rules\MediaUrlMediaIsImageRule;
use App\Rules\MediaUrlMediaMimesRule;
use App\Rules\MediaUrlTimeoutRule;
use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            "name"                               => ["required", "string", "max:200"],

            "description"                        => ["nullable"],
            "address"                            => ["nullable"],
            "email"                              => ["nullable", "email"],
            "url"                                => ["nullable", "url"],
            'mobile'                             => ["nullable", "max:20", "regex:/^[+0-9 ]+$/"],

            "contact_person_name"              => ["nullable"],
            "contact_person_designation"         => ["nullable"],
            "contact_person_email"               => ["nullable", "email"],
            'contact_person_mobile'              => ["nullable", "max:20", "regex:/^[+0-9 ]+$/"],

            "upload_thumbnail_image"             => ["nullable", "image", "mimes:jpg,jpeg,png,webp", "dimensions:min-width=512,min-height=512", "dimensions:ratio=1/1"],
            'media_selected_thumbnail_image_url' => [
                'nullable',
                "url",
                new MediaUrlTimeoutRule(),
                new MediaUrlMediaIsImageRule(),
                new MediaUrlMediaMimesRule(['jpg', 'jpeg', 'png', 'webp']),
                new MediaUrlMediaDimensionsRule(['ratio' => "1:1", 'min_width' => 512, 'min_height' => 512]),
            ],
        ];
    }

    public function messages()
    {
        return [
            "name.required"                                 => __("form-requests.company.name.required"),
            "name.string"                                   => __("form-requests.company.name.string"),
            "name.max"                                      => __("form-requests.company.name.max"),

            'email.email'                                   => __("form-requests.company.email.email"),

            "url.url"                                       => __("form-requests.company.url.url"),

            'mobile.max'                                    => __('form-requests.company.mobile.max'),
            'mobile.regex'                                  => __('form-requests.company.mobile.regex'),

            'contact_person_email.email'                    => __("form-requests.company.contact_person_email.email"),

            'contact_person_mobile.max'                     => __('form-requests.company.contact_person_mobile.max'),
            'contact_person_mobile.regex'                   => __('form-requests.companycontact_person_mobile.regex'),

            "upload_thumbnail_image.image"                  => __("form-requests.company.upload_thumbnail_image.image"),
            "upload_thumbnail_image.mimes"                  => __("form-requests.company.upload_thumbnail_image.mimes"),
            "upload_thumbnail_image.dimensions"             => __("form-requests.company.upload_thumbnail_image.dimensions"),

            "media_selected_thumbnail_image_url.url"        => __("form-requests.company.media_selected_thumbnail_image_url.url"),
            "media_selected_thumbnail_image_url.image"      => __("form-requests.company.media_selected_thumbnail_image_url.image"),
            "media_selected_thumbnail_image_url.mimes"      => __("form-requests.company.media_selected_thumbnail_image_url.mimes"),
            "media_selected_thumbnail_image_url.dimensions" => __("form-requests.company.media_selected_thumbnail_image_url.dimensions"),
            "media_selected_thumbnail_image_url.timeout"    => __("form-requests.api.timeout"),
        ];
    }

    public function withValidator($validator)
    {

        $record = Company::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($record) {
            $aVData = $validator->getData();

            if (isset($aVData["name"])) {
                $sameCount = Company::where("name", $aVData["name"]);
                if ($record) {
                    $sameCount = $sameCount->where("id", "!=", $record->id);
                }
                if (isset($aVData["has_parent"])) {
                    $sameCount = $sameCount->where("parent_id", $aVData["parent_id"]);
                }

                $sameCount = $sameCount->count();
                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'name', __("form-requests.company.name.unique"),
                    );
                }
            }

            if (isset($aVData['upload_thumbnail_image']) && isset($aVData['media_selected_thumbnail_image_url'])) {
                $validator->errors()->add(
                    'upload_thumbnail_image', __("form-requests.company.upload_thumbnail_image.select_one")
                );

                $validator->errors()->add(
                    'media_selected_thumbnail_image_url', __("form-requests.company.upload_thumbnail_image.select_one")
                );
            }

        });
    }
}
