<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Password akun bawaan seeder
    |--------------------------------------------------------------------------
    |
    | Tidak ada nilai bawaan. Di production seeder berhenti bila akun yang akan
    | dibuat tidak punya password di sini. Di lingkungan lain dibuat password
    | acak yang dicetak sekali ke konsol.
    |
    */

    'passwords' => [
        'admin' => env('SEED_ADMIN_PASSWORD'),
        'guest' => env('SEED_GUEST_PASSWORD'),
        'asesor' => env('SEED_ASESOR_PASSWORD'),
    ],

];
