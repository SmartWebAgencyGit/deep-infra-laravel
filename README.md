# Laravel DeepInfra

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![Laravel](https://img.shields.io/badge/Laravel-10.x%20%7C%2011.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue.svg)](https://php.net)

A powerful and elegant Laravel package for seamless integration with [DeepInfra](https://deepinfra.com) AI models. Build AI-powered applications with text generation, chat completions, embeddings, and more.

**Developed and maintained by [Smart Web Agency](https://smartwebagency.co.uk)** - Your trusted partner for custom Laravel development and AI integration solutions.

## Features

- **Chat Completions** - Build conversational AI with models like Llama 3.1, Mistral, Qwen, and more
- **Streaming Support** - Real-time AI responses with server-sent events
- **Text Embeddings** - Semantic search and similarity matching
- **Text Completions** - Generate and complete text with various models
- **Model Flexibility** - Access to 100+ open-source models via DeepInfra
- **Laravel Integration** - Clean Facade pattern, configuration, and service container binding
- **Error Handling** - Robust exception handling and logging
- **Type Safety** - Full PHPDoc annotations for better IDE support

## Installation

Install the package via Composer:

```bash
composer require smartwebagency/laravel-deepinfra
```

Publish the configuration file:

```bash
php artisan vendor:publish --tag=deepinfra-config
```

Add your DeepInfra API key to your `.env` file:

```env
DEEPINFRA_API_KEY=your-api-key-here
```

Get your free API key at [DeepInfra](https://deepinfra.com).

## Quick Start

### Chat Completions

```php
use SmartWebAgency\LaravelDeepInfra\Facades\DeepInfra;

$response = DeepInfra::chat(
    'meta-llama/Meta-Llama-3.1-8B-Instruct',
    [
        ['role' => 'system', 'content' => 'You are a helpful assistant.'],
        ['role' => 'user', 'content' => 'What is Laravel?'],
    ]
);

echo $response['choices'][0]['message']['content'];
```

### Streaming Responses

```php
DeepInfra::streamChat(
    'meta-llama/Meta-Llama-3.1-70B-Instruct',
    [
        ['role' => 'user', 'content' => 'Write a story about Laravel'],
    ],
    function ($chunk) {
        if (isset($chunk['choices'][0]['delta']['content'])) {
            echo $chunk['choices'][0]['delta']['content'];
        }
    }
);
```

### Text Embeddings

```php
$response = DeepInfra::embeddings(
    'BAAI/bge-base-en-v1.5',
    'Laravel is a web application framework with expressive, elegant syntax.'
);

$embedding = $response['data'][0]['embedding'];
```

### Text Completions

```php
$response = DeepInfra::completion(
    'meta-llama/Meta-Llama-3.1-8B-Instruct',
    'The best thing about Laravel is',
    [
        'max_tokens' => 100,
        'temperature' => 0.7,
    ]
);

echo $response['choices'][0]['text'];
```

## Configuration

The package comes with sensible defaults. You can customize behavior in `config/deepinfra.php`:

```php
return [
    'api_key' => env('DEEPINFRA_API_KEY'),
    'default_model' => env('DEEPINFRA_DEFAULT_MODEL', 'meta-llama/Meta-Llama-3.1-8B-Instruct'),
    'default_embedding_model' => env('DEEPINFRA_EMBEDDING_MODEL', 'BAAI/bge-base-en-v1.5'),
    'defaults' => [
        'temperature' => 0.7,
        'max_tokens' => 2048,
        'top_p' => 0.9,
    ],
];
```

## Available Models

DeepInfra provides access to 100+ open-source models. Popular choices:

### Chat/Completion Models
- `meta-llama/Meta-Llama-3.1-8B-Instruct`
- `meta-llama/Meta-Llama-3.1-70B-Instruct`
- `mistralai/Mistral-7B-Instruct-v0.3`
- `Qwen/Qwen2.5-72B-Instruct`
- `google/gemma-2-9b-it`

### Embedding Models
- `BAAI/bge-base-en-v1.5`
- `BAAI/bge-large-en-v1.5`
- `sentence-transformers/all-MiniLM-L6-v2`

See the full model list at [DeepInfra Models](https://deepinfra.com/models).

## Usage Examples

Check out the `/examples` directory for comprehensive examples:

- **BasicChatExample.php** - Simple chat completions
- **StreamingExample.php** - Real-time streaming responses
- **EmbeddingsExample.php** - Semantic search and embeddings
- **ControllerExample.php** - Laravel controller integration

## Use Cases

This package is perfect for building:

- **AI Chatbots** - Customer support, virtual assistants
- **Content Generation** - Blog posts, product descriptions, marketing copy
- **Semantic Search** - Find similar content, recommendation systems
- **Code Assistants** - Code generation and explanation
- **Data Analysis** - Extract insights from text
- **Translation** - Multi-language support
- **Summarization** - Condense long documents

## API Methods

### `chat(string $model, array $messages, array $options = []): array`

Generate chat completions with conversation history.

### `completion(string $model, string $prompt, array $options = []): array`

Generate text completions from a prompt.

### `embeddings(string $model, string|array $input): array`

Generate vector embeddings for text.

### `streamChat(string $model, array $messages, callable $callback, array $options = []): void`

Stream chat completions in real-time.

### `models(): array`

List all available models.

## Error Handling

The package throws exceptions for API errors:

```php
try {
    $response = DeepInfra::chat($model, $messages);
} catch (\Exception $e) {
    // Handle error
    Log::error('DeepInfra Error: ' . $e->getMessage());
}
```

## Testing

```bash
composer test
```

## Need Custom Development?

**[Smart Web Agency](https://smartwebagency.co.uk)** specializes in:

- Custom Laravel application development
- AI integration and machine learning solutions
- API development and third-party integrations
- Progressive web applications
- E-commerce platforms
- SaaS product development

**[Contact us](https://smartwebagency.co.uk/contact)** for your next Laravel project or AI integration needs.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## Security

If you discover any security-related issues, please email info@smartwebagency.co.uk instead of using the issue tracker.

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

## Credits

- **Developed by** [Smart Web Agency](https://smartwebagency.co.uk)
- Built for the Laravel community
- Powered by [DeepInfra](https://deepinfra.com)

## Support

- **Issues**: [GitHub Issues](https://github.com/smartwebagency/laravel-deepinfra/issues)
- **Documentation**: [smartwebagency.co.uk/open-source/laravel-deepinfra](https://smartwebagency.co.uk/open-source/laravel-deepinfra)
- **Email**: info@smartwebagency.co.uk

---

**Made with ❤️ by [Smart Web Agency](https://smartwebagency.co.uk)**
