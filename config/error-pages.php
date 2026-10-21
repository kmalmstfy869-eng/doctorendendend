<?php

/*
|--------------------------------------------------------------------------
| Error Pages — optional configuration
|--------------------------------------------------------------------------
| This file is OPTIONAL. Every key has a safe fallback inside the views,
| so the pages render correctly even if this file is not copied.
| Use plain URLs — never route() names you are not sure exist.
*/

return [

    // Brand name in header/footer/title. null => config('app.name').
    'brand' => env('ERROR_PAGES_BRAND'),

    // "Back to home" destination. null => url('/').
    'home_url' => null,

    // Login destination. null => route('login') if that route exists, otherwise hidden.
    'login_url' => null,

    // Show the top header bar.
    'show_header' => true,

    'footer_text' => 'دائمًا في خدمتك',

    /*
    | Helpful links (bottom row + header nav, max 5 in header).
    | icon: home, user, stethoscope, help, phone, search, map, mail, info
    */
    'links' => [
        ['label' => 'الرئيسية', 'url' => '/', 'icon' => 'home'],
        // ['label' => 'الأطباء',        'url' => '/doctors',     'icon' => 'user'],
        // ['label' => 'التخصصات',      'url' => '/specialties', 'icon' => 'stethoscope'],
        // ['label' => 'الأسئلة الشائعة', 'url' => '/faq',         'icon' => 'help'],
        // ['label' => 'تواصل معنا',     'url' => '/contact',     'icon' => 'phone'],
    ],
];
