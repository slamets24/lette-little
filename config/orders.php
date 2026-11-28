<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Bank Transfer Payment Window
    |--------------------------------------------------------------------------
    |
    | Unpaid bank transfer orders older than this many hours are cancelled by
    | the scheduled orders:cancel-expired-transfers command and their reserved
    | stock is released. Orders whose payment proof awaits review are kept.
    |
    */

    'bank_transfer_expiry_hours' => (int) env('ORDER_BANK_TRANSFER_EXPIRY_HOURS', 24),

];
