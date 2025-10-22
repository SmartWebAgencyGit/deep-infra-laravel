<?php

namespace SmartWebAgency\LaravelDeepInfra\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array chat(string $model, array $messages, array $options = [])
 * @method static array completion(string $model, string $prompt, array $options = [])
 * @method static array embeddings(string $model, string|array $input)
 * @method static void streamChat(string $model, array $messages, callable $callback, array $options = [])
 * @method static array models()
 *
 * @see \SmartWebAgency\LaravelDeepInfra\DeepInfraClient
 */
class DeepInfra extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'deepinfra';
    }
}
