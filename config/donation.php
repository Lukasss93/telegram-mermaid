<?php

return [
    'enabled' => env('DONATION_ENABLED', true),
    'terms' => env('DONATION_TERMS', 'https://telegra.ph/Terms-and-conditions-for-donation-payments-05-09'),
    'amounts' => [50, 100, 150, 250, 350, 500, 750, 1000, 1500, 2500, 5000, 10000],
    'support' => env('DONATION_SUPPORT', 'https://t.me/Lukasss93Support'),
];
