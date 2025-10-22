<?php

use SmartWebAgency\LaravelDeepInfra\Facades\DeepInfra;

// Basic chat completion
$response = DeepInfra::chat(
    'meta-llama/Meta-Llama-3.1-8B-Instruct',
    [
        ['role' => 'system', 'content' => 'You are a helpful assistant.'],
        ['role' => 'user', 'content' => 'What is Laravel?'],
    ]
);

echo $response['choices'][0]['message']['content'];

// Chat with custom options
$response = DeepInfra::chat(
    'meta-llama/Meta-Llama-3.1-70B-Instruct',
    [
        ['role' => 'user', 'content' => 'Write a haiku about coding'],
    ],
    [
        'temperature' => 0.9,
        'max_tokens' => 150,
        'top_p' => 0.95,
    ]
);

echo $response['choices'][0]['message']['content'];
