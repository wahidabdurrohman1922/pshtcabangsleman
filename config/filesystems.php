<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    */

    'disks' => [

        /*
        |--------------------------------------------------------------------------
        | Student Private - Local Storage
        |--------------------------------------------------------------------------
        | Penyimpanan lokal lama untuk file siswa.
        | Jangan dihapus selama proses migrasi.
        */

        'student_private' => [
            'driver' => 'local',
            'root' => storage_path('app/private/student-files'),
            'visibility' => 'private',
            'throw' => false,
            'report' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Supabase Student Storage
        |--------------------------------------------------------------------------
        | Penyimpanan cloud khusus foto dan dokumen siswa.
        | Bucket harus dalam kondisi PRIVATE.
        */

        'supabase_student' => [
            'driver' => 's3',

            'key' => env('SUPABASE_STORAGE_ACCESS_KEY'),
            'secret' => env('SUPABASE_STORAGE_SECRET_KEY'),

            'region' => env(
                'SUPABASE_STORAGE_REGION',
                'ap-northeast-1'
            ),

            'bucket' => env(
                'SUPABASE_STORAGE_BUCKET',
                'student-files'
            ),

            'endpoint' => env('SUPABASE_STORAGE_ENDPOINT'),

            'use_path_style_endpoint' => true,

            'visibility' => 'private',

            'throw' => true,
            'report' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | Local Storage
        |--------------------------------------------------------------------------
        */

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Public Storage
        |--------------------------------------------------------------------------
        */

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(
                env('APP_URL', 'http://localhost'),
                '/'
            ).'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | AWS S3
        |--------------------------------------------------------------------------
        | Konfigurasi AWS lama tetap dipertahankan.
        */

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env(
                'AWS_USE_PATH_STYLE_ENDPOINT',
                false
            ),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
