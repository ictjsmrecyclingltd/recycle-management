<?php
namespace App\Http\Requests;

use App\Models\User as Client;
use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                  => ["required", "max:255"],
            'email'                 => ["required", "email", "max:255"],

            'birth_date'            => ["nullable", "date"],
            'gender'                => ["required", "in:Male,Female,Other"],
            'religion'              => ["required", "in:Islam,Hindu,Chistian,Other"],
            'marital_status'        => ["required", "in:Single,Married,Divorce,Separated,Other"],
            'mobile'                => ["nullable", "max:20", "regex:/^[+0-9 ]+$/"],

            'profession'            => ["nullable", "max:255"],
            'profile_image'         => ["nullable", "image", "mimes:jpg,jpeg,png,webp"],

            "is_contact_person"     => ["required", "boolean"],
            "set_as_verify_email"   => ["required", "boolean"],
            "change_password"       => ["required", "boolean"],

            "password"              => ["nullable", "required_if:change_password,1", "string", "min:8", "confirmed"],
            "password_confirmation" => ["nullable", "required_if:change_password,1", "string"],
        ];
    }

    public function messages()
    {
        return [
            'name.required'                     => __('form-requests.client.name.required'),
            'name.string'                       => __('form-requests.client.name.string'),
            'name.max'                          => __('form-requests.client.name.max'),

            'email.required'                    => __('form-requests.client.email.required'),
            'email.string'                      => __('form-requests.client.email.string'),
            'email.max'                         => __('form-requests.client.email.max'),
            'email.unique'                      => __('form-requests.client.email.unique'),

            'birth_date.date'                   => __('form-requests.client.birth_date.date'),

            'gender.required'                   => __('form-requests.client.gender.required'),
            'religion.required'                 => __('form-requests.client.religion.required'),
            'marital_status.required'           => __('form-requests.client.marital_status.required'),

            'mobile.max'                        => __('form-requests.client.mobile.max'),
            'mobile.regex'                      => __('form-requests.client.mobile.regex'),

            'profession.required'               => __('form-requests.client.profession.required'),
            'profession.string'                 => __('form-requests.client.profession.string'),
            'profession.max'                    => __('form-requests.client.profession.max'),

            'profile_image.image'               => __('form-requests.client.profile_image.image'),
            'profile_image.mimes'               => __('form-requests.client.profile_image.mimes'),
            'profile_image.dimensions'          => __('form-requests.client.profile_image.dimensions'),

            'change_password.required'          => __('form-requests.client.change_password.required'),
            'change_password.boolean'           => __('form-requests.client.change_password.boolean'),

            'is_contact_person.required'        => __('form-requests.client.is_contact_person.required'),
            'is_contact_person.boolean'         => __('form-requests.client.is_contact_person.boolean'),

            'set_as_verify_email.required'      => __('form-requests.client.set_as_verify_email.required'),
            'set_as_verify_email.boolean'       => __('form-requests.client.set_as_verify_email.boolean'),

            'password.required_if'              => __('form-requests.client.password.required_if'),
            'password.string'                   => __('form-requests.client.password.string'),
            'password.min'                      => __('form-requests.client.password.min'),
            'password.confirmed'                => __('form-requests.client.password.confirmed'),

            'password_confirmation.required_if' => __('form-requests.client.password_confirmation.required_if'),
        ];
    }

    public function withValidator($validator)
    {
        $record = Client::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($record) {
            $aVData = $validator->getData();

            if (isset($aVData["email"])) {
                $sameCount = Client::where("email", $aVData["email"]);
                if ($record) {
                    $sameCount = $sameCount->where("id", "!=", $record->id);
                }

                $sameCount = $sameCount->count();

                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'email', __("form-requests.client.email.unique"),
                    );
                }
            }

        });
    }
}
