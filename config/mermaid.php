<?php

return [
    'inline'=>[
        'max_chars' => 250,
        'cache_time' => (int)env('MERMAID_INLINE_CACHE_TIME', 60 * 60),
    ]
];
