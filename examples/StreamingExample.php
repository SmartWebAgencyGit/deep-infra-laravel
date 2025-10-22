<?php

use SmartWebAgency\LaravelDeepInfra\Facades\DeepInfra;

// Stream chat completions for real-time output
DeepInfra::streamChat(
    'meta-llama/Meta-Llama-3.1-8B-Instruct',
    [
        ['role' => 'user', 'content' => 'Tell me a story about Laravel'],
    ],
    function ($chunk) {
        // This callback is called for each chunk of the response
        if (isset($chunk['choices'][0]['delta']['content'])) {
            echo $chunk['choices'][0]['delta']['content'];
        }
    },
    [
        'temperature' => 0.8,
        'max_tokens' => 500,
    ]
);
