<?php

return [
    'inline'=>[
        'max_chars' => 250,
        'cache_time' => (int)env('MERMAID_INLINE_CACHE_TIME', 0),
    ],

    'scales' => [1, 2, 5, 10],
];
