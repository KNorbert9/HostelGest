<?php
return [
    'name'              => env('HOTEL_NAME', 'Hôtel Manager'),
    'currency'          => env('HOTEL_CURRENCY', 'XOF'),
    'currency_symbol'   => env('HOTEL_CURRENCY_SYMBOL', 'FCFA'),
    'tax_rate'          => (float) env('HOTEL_TAX_RATE', 18),
    'deposit_percent'   => (float) env('HOTEL_DEPOSIT_PERCENT', 30),
    'checkin_time'      => env('HOTEL_CHECKIN_TIME', '14:00'),
    'checkout_time'     => env('HOTEL_CHECKOUT_TIME', '12:00'),
];
