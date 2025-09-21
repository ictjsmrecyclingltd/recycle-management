<?php

return [
    'media'                  => [
        'save'   => [
            'success' => 'Media saved successfully.',
            'failed'  => 'Failed to save media.',
        ],
        'delete' => [
            'success' => 'Media deleted successfully.',
            'failed'  => 'Failed to delete media.',
        ],
    ],

    'activity_log'           => [
        'delete' => [
            'success' => 'Activity log deleted successfully.',
            'failed'  => 'Failed to delete activity log.',
        ],
    ],

    'setting'                => [
        'robots_txt'    => [
            'success'                       => 'Robots.txt saved successfully.',
            'failed'                        => 'Failed to save robots.txt.',
            'failed_directory'              => 'Failed to create directory for robots.txt.',
            'failed_directory_not_writable' => 'Directory is not writable.',
        ],
        'ads_txt'       => [
            'success'                       => 'Ads.txt saved successfully.',
            'failed'                        => 'Failed to save ads.txt.',
            'failed_directory'              => 'Failed to create directory for ads.txt.',
            'failed_directory_not_writable' => 'Directory is not writable.',
        ],

        'storage_link'  => [
            'success' => 'Storage link successfully generate.',
            'failed'  => 'Failed to generate storage link.',
        ],

        'setting'       => [
            'success' => 'Setting successfully Update',
            'failed'  => 'Failed toupdate setting.',
        ],

        'queue_monitor' => [
            'stale'   => [
                'success' => 'Queue monitor successfully stale.',
                'failed'  => 'Failed to stale queue monitor.',
            ],

            'purge'   => [
                'success' => 'Queue monitor successfully purge.',
                'failed'  => 'Failed to purge queue monitor.',
            ],

            'flush'   => [
                'success' => 'Queue monitor successfully flush.',
                'failed'  => 'Failed to flush queue monitor.',
            ],

            'clear'   => [
                'success' => 'Queue monitor successfully clear.',
                'failed'  => 'Failed to clear queue monitor.',
            ],

            'restart' => [
                'success' => 'Queue monitor successfully restart.',
                'failed'  => 'Failed to restart queue monitor.',
            ],

            'start'   => [
                'success' => 'Queue monitor successfully start.',
                'failed'  => 'Failed to start queue monitor.',
            ],
        ],
    ],

    'company'                => [
        'save'     => [
            'success' => 'Company saved successfully.',
            'failed'  => 'Failed to save company.',
        ],
        'active'   => [
            'success' => 'Company active successfully.',
            'failed'  => 'Failed to active company.',
        ],
        'inactive' => [
            'success' => 'Company inactive successfully.',
            'failed'  => 'Failed to inactive company.',
        ],
        'delete'   => [
            'success' => 'Company deleted successfully.',
            'failed'  => 'Failed to delete company.',
        ],
    ],

    'e_waste'                => [
        'save'     => [
            'success' => 'E Waste saved successfully.',
            'failed'  => 'Failed to save e waste.',
        ],
        'active'   => [
            'success' => 'E Waste active successfully.',
            'failed'  => 'Failed to active e waste.',
        ],
        'inactive' => [
            'success' => 'E Waste inactive successfully.',
            'failed'  => 'Failed to inactive e waste.',
        ],
        'delete'   => [
            'success' => 'E Waste deleted successfully.',
            'failed'  => 'Failed to delete e waste.',
        ],
    ],

    'client'                 => [
        'save'     => [
            'success' => 'Client saved successfully.',
            'failed'  => 'Failed to save client.',
        ],
        'active'   => [
            'success' => 'Client active successfully.',
            'failed'  => 'Failed to active client.',
        ],
        'inactive' => [
            'success' => 'Client inactive successfully.',
            'failed'  => 'Failed to inactive client.',
        ],
        'delete'   => [
            'success' => 'Client deleted successfully.',
            'failed'  => 'Failed to delete client.',
        ],
    ],

    'metal_composition'      => [
        'save'     => [
            'success' => 'Metal Composition saved successfully.',
            'failed'  => 'Failed to save metal composition.',
        ],
        'active'   => [
            'success' => 'Metal Composition active successfully.',
            'failed'  => 'Failed to active metal composition.',
        ],
        'inactive' => [
            'success' => 'Metal Composition inactive successfully.',
            'failed'  => 'Failed to inactive metal composition.',
        ],
        'delete'   => [
            'success' => 'Metal Composition deleted successfully.',
            'failed'  => 'Failed to delete metal composition.',
        ],
    ],

    'metal_composition_item' => [
        'save'     => [
            'success' => 'Metal Composition item saved successfully.',
            'failed'  => 'Failed to save metal composition item.',
        ],
        'active'   => [
            'success' => 'Metal Composition item active successfully.',
            'failed'  => 'Failed to active metal composition item.',
        ],
        'inactive' => [
            'success' => 'Metal Composition item inactive successfully.',
            'failed'  => 'Failed to inactive metal composition item.',
        ],
        'delete'   => [
            'success' => 'Metal Composition item deleted successfully.',
            'failed'  => 'Failed to delete metal composition item.',
        ],
    ],

    'user'                 => [
        'save'     => [
            'success' => 'User saved successfully.',
            'failed'  => 'Failed to save user.',
        ],
        'active'   => [
            'success' => 'User active successfully.',
            'failed'  => 'Failed to active user.',
        ],
        'inactive' => [
            'success' => 'User inactive successfully.',
            'failed'  => 'Failed to inactive user.',
        ],
        'delete'   => [
            'success' => 'User deleted successfully.',
            'failed'  => 'Failed to delete user.',
        ],
    ],

    // Auth
    'auth'                   => [
        'login'              => [
            'success'         => 'Logged in successfully.',
            'fail'            => 'Login failed.',
            'credential_fail' => 'Login failed. Invalid credentials.',
        ],
        'logout'             => [
            'success' => 'Logged out successfully.',
            'fail'    => 'Logout failed.',
        ],
        'register'           => [
            'success' => 'Registered successfully.',
            'fail'    => 'Registration failed.',
        ],
        'reset_password'     => [
            'success' => 'Password reset successfully.',
            'fail'    => 'Password reset failed.',
        ],
        'forget_password'    => [
            'success' => 'Password reset request sent successfully.',
            'fail'    => 'Failed to send password reset request.',
        ],
        'email_verification' => [
            'success'         => 'Email verified successfully.',
            'fail'            => 'Email verification failed.',
            'request_success' => 'Email verification link sent successfully.',
            'request_fail'    => 'Failed to send email verification link.',
            'expired'         => 'Verification link is invalid or expired.',
        ],
        'profile'            => [
            'save' => [
                'success' => 'Auth user profile saved successfully.',
                'failed'  => 'Failed to save auth user profile.',
            ],
        ],
        'account'            => [
            'save' => [
                'success' => 'Auth user account saved successfully.',
                'failed'  => 'Failed to save auth user account.',
            ],
        ],
    ],
];
