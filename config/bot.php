<?php

return [

    'version' => '2.0.0',
    'username' => env('BOT_USERNAME'),
    'privacy' => env('BOT_PRIVACY', 'https://telegra.ph/Privacy-Policy-05-09-9'),
    'changelog' => env('BOT_CHANGELOG', 'https://telegra.ph/Bot-Changelog--newmermaidbot-12-16'),
    'source' => env('BOT_SOURCE', 'https://github.com/lukasss93/telegram-mermaid'),

    'owner' => [
        'id' => (int)env('BOT_OWNER_ID'),
        'channel' => env('BOT_OWNER_CHANNEL', 'https://t.me/LKS93C'),
        'support' => env('BOT_OWNER_SUPPORT', 'https://t.me/Lukasss93Support'),
    ],

];
