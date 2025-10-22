<?php

namespace SmartWebAgency\LaravelDeepInfra\Tests;

use Orchestra\Testbench\TestCase;
use SmartWebAgency\LaravelDeepInfra\DeepInfraClient;
use SmartWebAgency\LaravelDeepInfra\DeepInfraServiceProvider;
use SmartWebAgency\LaravelDeepInfra\Facades\DeepInfra;

class DeepInfraClientTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [DeepInfraServiceProvider::class];
    }

    protected function getPackageAliases($app)
    {
        return [
            'DeepInfra' => DeepInfra::class,
        ];
    }

    protected function defineEnvironment($app)
    {
        $app['config']->set('deepinfra.api_key', 'test-api-key');
        $app['config']->set('deepinfra.default_model', 'meta-llama/Meta-Llama-3.1-8B-Instruct');
    }

    public function test_client_can_be_instantiated()
    {
        $client = new DeepInfraClient('test-api-key');
        $this->assertInstanceOf(DeepInfraClient::class, $client);
    }

    public function test_facade_works()
    {
        $this->assertTrue(class_exists(DeepInfra::class));
    }

    public function test_service_provider_registers_singleton()
    {
        $instance1 = app('deepinfra');
        $instance2 = app('deepinfra');

        $this->assertSame($instance1, $instance2);
    }

    public function test_config_is_loaded()
    {
        $this->assertEquals('test-api-key', config('deepinfra.api_key'));
        $this->assertEquals('meta-llama/Meta-Llama-3.1-8B-Instruct', config('deepinfra.default_model'));
    }

    public function test_throws_exception_when_api_key_missing()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('DeepInfra API key not configured');

        config(['deepinfra.api_key' => null]);
        app()->forgetInstance('deepinfra');
        app('deepinfra');
    }
}
