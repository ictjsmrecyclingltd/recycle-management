<?php

return [
    "api"                       => [
        'timeout' => 'Api responce timeout.',
    ],

    "select_from_media_library" => [
        "url"        => "Selected media must be a valid url",
        'image'      => 'Selected media is not image.',
        'mimes'      => 'Selected media must be one of :allowed.',
        'dimensions' => 'Selected media dimensions must be ratio :ratio and minimum :min_width x :min_height pixels.',
    ],

    'auth'                      => [
        'login'           => [
            'email'    => [
                'required' => 'Please enter your email address.',
                'email'    => 'Enter a valid email format.',
                'exists'   => 'Email does not found.',
            ],
            'password' => [
                'required' => 'Your password is required.',
            ],
        ],

        'register'        => [
            "is_not_allow" => "Registration is not allow",
            'name'         => [
                'required' => 'Please enter your name.',
            ],
            'email'        => [
                'required' => 'Please provide a valid email address.',
                'email'    => 'The email must be a valid email format.',
                'unique'   => 'This email is already registered.',
            ],
            'password'     => [
                'required'  => 'Please choose a password.',
                'min'       => 'Password must be at least 8 characters.',
                'confirmed' => 'Password confirmation does not match.',
            ],
        ],

        'forgot_password' => [
            'email' => [
                'required' => 'Please enter your email address.',
                'email'    => 'Enter a valid email address.',
                'exists'   => 'We can’t find a user with that email address.',
            ],
        ],

        'reset_password'  => [
            'token'    => [
                'required' => 'The reset token is missing or invalid.',
            ],
            'email'    => [
                'required' => 'Please enter your email.',
                'email'    => 'Enter a valid email address.',
                'exists'   => 'No account found with this email.',
            ],
            'password' => [
                'required'  => 'Please enter a new password.',
                'min'       => 'Password must be at least 8 characters.',
                'confirmed' => 'Password confirmation does not match.',
            ],
        ],

        'user_account'    => [
            'name'                  => [
                'required' => 'Name is required.',
                'string'   => 'Name must be string.',
                'max'      => 'Name max chars is 200.',
            ],
            'email'                 => [
                'required' => 'Email is required.',
                'string'   => 'Email must be string.',
                'max'      => 'Email max chars is 200.',
                'unique'   => 'Email must be unique.',
            ],
            'change_password'       => [
                'required' => 'Change password is required.',
            ],
            'password_confirmation' => [
                'required_if' => 'Password confirmation is required.',
            ],

            'password'              => [
                'required'  => 'Please enter a password.',
                'min'       => 'Password must be at least 8 characters.',
                'confirmed' => 'Password confirmation does not match.',
            ],
        ],

        'user_profile'    => [
            'name'           => [
                'required' => 'Name is required.',
                'max'      => 'Name max char is 255.',
            ],
            'birth_date'     => [
                'date' => 'Birth date must be a date.',
            ],
            'gender'         => [
                'required' => 'Gender is required.',
            ],
            'religion'       => [
                'required' => 'Religion is required.',
            ],
            'marital_status' => [
                'required' => 'Marital status is required.',
            ],
            'mobile'         => [
                'max'   => 'Mobile max char is 20.',
                'regex' => 'Mobile must be number.',
            ],
            'profession'     => [
                'required' => 'Profession is required.',
                'string'   => 'Profession must be string.',
                'max'      => 'Profession max chars is 200.',
            ],
            'profile_image'  => [
                'image'      => 'Upload feature image must be image.',
                'mimes'      => 'Upload feature image is mimes must be one out of [jpg,jpeg,png,webp].',
                'dimensions' => 'Upload feature image must be dimensions ratio is 1:1 and  size 512x512px.',
            ],
        ],
    ],

    'media'                     => [
        'name'       => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
        ],
        'alt'        => [
            'string' => 'Alt must be string.',
        ],
        'caption'    => [
            'string' => 'Caption must be string.',
        ],
        'media_type' => [
            'required' => 'Media_type is required.',
            'in'       => "Media_type must be one out of ['Upload, Url'].",
        ],
        'media'      => [
            'required_if' => 'Media is required.',
        ],
        'media_url'  => [
            'required_if' => 'Media url is required.',
            'url'         => 'Media url must be url.',
        ],
    ],

    'company'                   => [
        'name'                               => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],

        'email'                              => [
            'email' => 'Email must be email.',
        ],

        'url'                                => [
            'url' => 'Url must be url.',
        ],

        'mobile'                             => [
            'max'   => 'Mobile max char is 20.',
            'regex' => 'Mobile must be number.',
        ],

        'contact_person_email'               => [
            'email' => 'Contact email must be email.',
        ],

        'contact_person_mobile'              => [
            'max'   => 'Contact mobile max char is 20.',
            'regex' => 'Contact mobile must be number.',
        ],

        'upload_thumbnail_imag'              => [
            'image'      => 'Upload feature image must be image.',
            'mimes'      => 'Upload feature image is mimes must be one out of [jpg,jpeg,png,webp].',
            'dimensions' => 'Upload feature image must be dimensions ratio is 1:1 and min size 512x512px.',
            "select_one" => "Select one out of [Upload or select from media].",
        ],
        "media_selected_thumbnail_image_url" => [
            "url"        => "Selecte feature image must be a valid url",
            "select_one" => "Select one out of [Upload or select from media].",
            'image'      => 'Selecte feature image must be image.',
            'mimes'      => 'Selecte feature image is mimes must be one out of [jpg,jpeg,png,webp].',
            'dimensions' => 'Selected feature image must be dimensions ratio is 1:1 and  min size 512x512px.',
        ],
    ],

    'e_waste'                   => [
        'name'   => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],

        'weight' => [
            'weight' => 'Weight at least 0.',
        ],
    ],

    'client'                    => [
        'name'                  => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],
        'email'                 => [
            'required' => 'Email is required.',
            'string'   => 'Email must be string.',
            'max'      => 'Email max chars is 200.',
            'unique'   => 'Email must be unique.',
        ],
        'birth_date'            => [
            'date' => 'Birth date must be a date.',
        ],
        'gender'                => [
            'required' => 'Gender is required.',
        ],
        'religion'              => [
            'required' => 'Religion is required.',
        ],
        'marital_status'        => [
            'required' => 'Marital status is required.',
        ],
        'mobile'                => [
            'max'   => 'Mobile max char is 20.',
            'regex' => 'Mobile must be number.',
        ],
        'profession'            => [
            'required' => 'Profession is required.',
            'string'   => 'Profession must be string.',
            'max'      => 'Profession max chars is 200.',
        ],
        'profile_image'         => [
            'image'      => 'Upload feature image must be image.',
            'mimes'      => 'Upload feature image is mimes must be one out of [jpg,jpeg,png,webp].',
            'dimensions' => 'Upload feature image must be dimensions ratio is 1:1 and  size 512x512px.',
        ],

        'change_password'       => [
            'required' => 'Change password is required.',
            'boolean'  => 'Change password must be true or false.',
        ],

        'password_confirmation' => [
            'required_if' => 'Password confirmation is required.',
            'boolean'     => 'Password confirmation must be true or false.',
        ],

        'password'              => [
            'required'  => 'Please enter a password.',
            'min'       => 'Password must be at least 8 characters.',
            'confirmed' => 'Password confirmation does not match.',
        ],
    ],

    'user'                      => [
        'name'                  => [
            'required' => 'Name is required.',
            'string'   => 'Name must be string.',
            'max'      => 'Name max chars is 200.',
            'unique'   => 'Name must be unique.',
        ],
        'email'                 => [
            'required' => 'Email is required.',
            'string'   => 'Email must be string.',
            'max'      => 'Email max chars is 200.',
            'unique'   => 'Email must be unique.',
        ],
        'birth_date'            => [
            'date' => 'Birth date must be a date.',
        ],
        'gender'                => [
            'required' => 'Gender is required.',
        ],
        'religion'              => [
            'required' => 'Religion is required.',
        ],
        'marital_status'        => [
            'required' => 'Marital status is required.',
        ],
        'mobile'                => [
            'max'   => 'Mobile max char is 20.',
            'regex' => 'Mobile must be number.',
        ],
        'profession'            => [
            'required' => 'Profession is required.',
            'string'   => 'Profession must be string.',
            'max'      => 'Profession max chars is 200.',
        ],
        'profile_image'         => [
            'image'      => 'Upload feature image must be image.',
            'mimes'      => 'Upload feature image is mimes must be one out of [jpg,jpeg,png,webp].',
            'dimensions' => 'Upload feature image must be dimensions ratio is 1:1 and  size 512x512px.',
        ],

        'change_password'       => [
            'required' => 'Change password is required.',
            'boolean'  => 'Change password must be true or false.',
        ],

        'password_confirmation' => [
            'required_if' => 'Password confirmation is required.',
            'boolean'     => 'Password confirmation must be true or false.',
        ],

        'password'              => [
            'required'  => 'Please enter a password.',
            'min'       => 'Password must be at least 8 characters.',
            'confirmed' => 'Password confirmation does not match.',
        ],
    ],

    'metal_composition'         => [
        'date'       => [
            'required' => 'Date is required.',
            'date'     => 'Dte must be date.',
        ],

        'company_id' => [
            'required' => 'Company is required.',
            'unknown'  => 'Unknown company.',
        ],

        'e_waste_id' => [
            'required' => 'E waste is required.',
            'unknown'  => 'Unknown e waste.',
        ],
    ],

    'metal_composition_items'   => [
        'quantity' => [
            'required' => 'Quantity is required.',
            'numeric'  => 'Quantity must be numeric.',
        ],

        'weight'   => [
            'required' => 'Weight is required.',
            'numeric'  => 'Weight must be numeric.',
        ],
    ],

];
