
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Cabang PSHT SLEMAN
    |--------------------------------------------------------------------------
    */

    'admin' => [
        'username' => env('SIMASHTER_ADMIN_USERNAME', 'admincabang'),

        'name' => env(
            'SIMASHTER_ADMIN_NAME',
            'Administrator Cabang PSHT Sleman'
        ),

        'email' => env('SIMASHTER_ADMIN_EMAIL'),
        'password' => env('SIMASHTER_ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Periode Pendidikan Suro
    |--------------------------------------------------------------------------
    */

    'period' => [
        'name' => env('SIMASHTER_PERIOD_NAME', '2026/2027'),
        'start_date' => env('SIMASHTER_PERIOD_START_DATE'),
        'end_date' => env('SIMASHTER_PERIOD_END_DATE'),
        'age_cutoff_date' => env('SIMASHTER_AGE_CUTOFF_DATE'),
    ],

];
