<?php

namespace SmartWebAgency\LaravelDeepInfra;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class DeepInfraClient
{
    protected Client $client;
    protected string $apiKey;
    protected string $baseUrl = 'https://api.deepinfra.com/v1/openai';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Generate chat completions using DeepInfra models
     *
     * @param string $model Model name (e.g., 'meta-llama/Meta-Llama-3.1-8B-Instruct')
     * @param array $messages Array of messages with 'role' and 'content'
     * @param array $options Additional options (temperature, max_tokens, etc.)
     * @return array
     * @throws \Exception
     */
    public function chat(string $model, array $messages, array $options = []): array
    {
        try {
            $response = $this->client->post('/chat/completions', [
                'json' => array_merge([
                    'model' => $model,
                    'messages' => $messages,
                ], $options),
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::error('DeepInfra API Error: ' . $e->getMessage());
            throw new \Exception('Failed to generate chat completion: ' . $e->getMessage());
        }
    }

    /**
     * Generate text completions using DeepInfra models
     *
     * @param string $model Model name
     * @param string $prompt The prompt to complete
     * @param array $options Additional options
     * @return array
     * @throws \Exception
     */
    public function completion(string $model, string $prompt, array $options = []): array
    {
        try {
            $response = $this->client->post('/completions', [
                'json' => array_merge([
                    'model' => $model,
                    'prompt' => $prompt,
                ], $options),
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::error('DeepInfra API Error: ' . $e->getMessage());
            throw new \Exception('Failed to generate completion: ' . $e->getMessage());
        }
    }

    /**
     * Generate embeddings for text
     *
     * @param string $model Model name (e.g., 'BAAI/bge-base-en-v1.5')
     * @param string|array $input Text or array of texts to embed
     * @return array
     * @throws \Exception
     */
    public function embeddings(string $model, string|array $input): array
    {
        try {
            $response = $this->client->post('/embeddings', [
                'json' => [
                    'model' => $model,
                    'input' => $input,
                ],
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::error('DeepInfra API Error: ' . $e->getMessage());
            throw new \Exception('Failed to generate embeddings: ' . $e->getMessage());
        }
    }

    /**
     * Stream chat completions
     *
     * @param string $model Model name
     * @param array $messages Array of messages
     * @param callable $callback Callback function to handle each chunk
     * @param array $options Additional options
     * @return void
     * @throws \Exception
     */
    public function streamChat(string $model, array $messages, callable $callback, array $options = []): void
    {
        try {
            $response = $this->client->post('/chat/completions', [
                'json' => array_merge([
                    'model' => $model,
                    'messages' => $messages,
                    'stream' => true,
                ], $options),
                'stream' => true,
            ]);

            $body = $response->getBody();
            while (!$body->eof()) {
                $line = $this->readLine($body);
                if (str_starts_with($line, 'data: ')) {
                    $data = substr($line, 6);
                    if ($data === '[DONE]') {
                        break;
                    }
                    $json = json_decode($data, true);
                    if ($json) {
                        $callback($json);
                    }
                }
            }
        } catch (GuzzleException $e) {
            Log::error('DeepInfra API Error: ' . $e->getMessage());
            throw new \Exception('Failed to stream chat completion: ' . $e->getMessage());
        }
    }

    /**
     * Read a line from the stream
     */
    protected function readLine($stream): string
    {
        $buffer = '';
        while (!$stream->eof()) {
            $byte = $stream->read(1);
            if ($byte === "\n") {
                break;
            }
            $buffer .= $byte;
        }
        return trim($buffer);
    }

    /**
     * List available models
     *
     * @return array
     * @throws \Exception
     */
    public function models(): array
    {
        try {
            $response = $this->client->get('/models');
            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::error('DeepInfra API Error: ' . $e->getMessage());
            throw new \Exception('Failed to fetch models: ' . $e->getMessage());
        }
    }
}
