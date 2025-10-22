<?php

return [

    /*
    |--------------------------------------------------------------------------
    | DeepInfra API Key
    |--------------------------------------------------------------------------
    |
    | Your DeepInfra API key. You can get one from https://deepinfra.com
    | Set this in your .env file as DEEPINFRA_API_KEY
    |
    */

    'api_key' => env('DEEPINFRA_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Default Model
    |--------------------------------------------------------------------------
    |
    | The default model to use for completions if none is specified.
    | Popular options:
    | - meta-llama/Meta-Llama-3.1-8B-Instruct
    | - meta-llama/Meta-Llama-3.1-70B-Instruct
    | - mistralai/Mistral-7B-Instruct-v0.3
    | - Qwen/Qwen2.5-72B-Instruct
    |
    */

    'default_model' => env('DEEPINFRA_DEFAULT_MODEL', 'meta-llama/Meta-Llama-3.1-8B-Instruct'),

    /*
    |--------------------------------------------------------------------------
    | Default Embedding Model
    |--------------------------------------------------------------------------
    |
    | The default model to use for embeddings if none is specified.
    | Popular options:
    | - BAAI/bge-base-en-v1.5
    | - BAAI/bge-large-en-v1.5
    | - sentence-transformers/all-MiniLM-L6-v2
    |
    */

    'default_embedding_model' => env('DEEPINFRA_EMBEDDING_MODEL', 'BAAI/bge-base-en-v1.5'),

    /*
    |--------------------------------------------------------------------------
    | Default Options
    |--------------------------------------------------------------------------
    |
    | Default options for API requests. These can be overridden per request.
    |
    */

    'defaults' => [
        'temperature' => 0.7,
        'max_tokens' => 2048,
        'top_p' => 0.9,
    ],

];
