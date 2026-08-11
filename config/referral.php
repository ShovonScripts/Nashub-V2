<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Referral Program
    |--------------------------------------------------------------------------
    |
    | Admin can override any of these at runtime via the `settings` table
    | (keys prefixed `referral_*`). Values here are the factory defaults.
    |
    */
    'enabled' => false,

    'code' => [
        'length' => 10,
        'alphabet' => '23456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz',
    ],

    'guards' => [
        'self_referral' => true,
        'monthly_cap' => true,
    ],

    'max_per_month' => 5,

    'hold_days' => 7,

    'cookie' => [
        'name' => 'nashub_ref',
        'lifetime_days' => 30,
    ],
];
