<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Users
    |--------------------------------------------------------------------------
    |
    | This are the default users that will have the admin role
    |
    */

    'admin_users' => [
        'admin' => [
            'name' => env('ST_ADMIN_NAME', 'John Doe'),
            'email' => env('ST_ADMIN_EMAIL', 'admin@example.com'),
            'password' => env('ST_ADMIN_PASSWORD'),
        ],
        'ceo' => [
            'name' => env('ST_CEO_NAME', 'Jane Ceo'),
            'email' => env('ST_CEO_EMAIL', 'ceo@example.com'),
            'password' => env('ST_CEO_PASSWORD'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact details
    |--------------------------------------------------------------------------
    |
    | This are the default contact details that will be used as initial values
    | for the settings migration. They can be changed on the settings page.
    |
    */

    'contact_details' => [
        'name' => env('ST_CONTACT_NAME', ''),
        'company_name' => env('ST_CONTACT_COMPANY_NAME', ''),
        'company_number' => env('ST_CONTACT_COMPANY_NUMBER', ''),
        'address' => env('ST_CONTACT_ADDRESS', ''),
        'city' => env('ST_CONTACT_CITY', ''),
        'country' => env('ST_CONTACT_COUNTRY', ''),
        'email' => env('ST_CONTACT_EMAIL', ''),
        'phone' => env('ST_CONTACT_PHONE', ''),
    ],

    'social_links' => [
        'facebook' => env('ST_SOCIAL_FACEBOOK', ''),
        'instagram' => env('ST_SOCIAL_INSTAGRAM', ''),
        'linkedin' => env('ST_SOCIAL_LINKEDIN', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Options
    |--------------------------------------------------------------------------
    |
    | Optional implementation-specific application requirements.
    | These options are used to switch on/off certain application features.
    |
    */

    'options' => [
        'enable_public_login' => env('ST_ENABLE_PUBLIC_LOGIN', true),
        'enable_shopping_cart' => env('ST_ENABLE_SHOPPING_CART', true),
        'enable_shop_management' => env('ST_ENABLE_SHOP_MANAGEMENT', true),
        'enable_blog_management' => env('ST_ENABLE_BLOG_MANAGEMENT', true),
        'enable_project_management' => env('ST_ENABLE_PROJECT_MANAGEMENT', true),
        'enable_page_management' => env('ST_ENABLE_PAGE_MANAGEMENT', true),
        'enable_opening_hours' => env('ST_ENABLE_OPENING_HOURS', true),
        'enable_contact_messages' => env('ST_ENABLE_CONTACT_MESSAGES', true),
    ],
];
