<?php

namespace Aslnbxrz\PaymentProviders\Managers;

use Aslnbxrz\PaymentProviders\Contracts\PaymentProvider;
use Aslnbxrz\PaymentProviders\Events\PaymentProviderWasCalled;
use Aslnbxrz\PaymentProviders\Exceptions\ProviderNotConfiguredException;
use Aslnbxrz\PaymentProviders\Exceptions\ProviderNotFoundException;
use Illuminate\Support\Manager;

class PaymentProviderManager extends Manager
{
    protected array $providers = [];

    public function __construct($app)
    {
        parent::__construct($app);
        $this->registerDefaultProviders();
    }

    /**
     * Get a payment provider by name
     */
    public function provider(string $name): PaymentProvider
    {
        if (!isset($this->providers[$name])) {
            throw new ProviderNotFoundException("Payment provider '{$name}' not found.");
        }

        $provider = $this->providers[$name];

        if (!$provider->isConfigured()) {
            throw new ProviderNotConfiguredException("Payment provider '{$name}' is not configured.");
        }

        return $provider;
    }

    /**
     * Get all available providers
     */
    public function getAvailableProviders(): array
    {
        return array_keys($this->providers);
    }

    /**
     * Get all configured providers
     */
    public function getConfiguredProviders(): array
    {
        return array_filter($this->providers, function (PaymentProvider $provider) {
            return $provider->isConfigured();
        });
    }

    /**
     * Check if provider exists
     */
    public function hasProvider(string $name): bool
    {
        return isset($this->providers[$name]);
    }

    /**
     * Register a new provider
     */
    public function registerProvider(string $name, string $providerClass): void
    {
        $this->providers[$name] = $this->app->make($providerClass);
    }

    /**
     * Get provider configuration from Laravel services config
     */
    public function getProviderConfig(string $name): array
    {
        return config("services.payments.{$name}", []);
    }

    /**
     * Get default provider
     */
    public function getDefaultProvider(): ?PaymentProvider
    {
        $default = config('services.payments.default');
        
        if (!$default || !$this->hasProvider($default)) {
            return null;
        }

        try {
            return $this->provider($default);
        } catch (ProviderNotConfiguredException $e) {
            return null;
        }
    }

    /**
     * Extend payment provider (similar to Socialite)
     */
    public function extend(string $name, string $providerClass): void
    {
        $this->registerProvider($name, $providerClass);
        
        // Fire event for provider registration
        event(new PaymentProviderWasCalled($name, $providerClass));
    }

    /**
     * Register default providers
     */
    protected function registerDefaultProviders(): void
    {
        // Listen for provider registration events
        $this->app['events']->listen(PaymentProviderWasCalled::class, function (PaymentProviderWasCalled $event) {
            $this->registerProvider($event->providerName, $event->providerClass);
        });
    }

    /**
     * Get the default driver name
     */
    public function getDefaultDriver(): string
    {
        return config('services.payments.default', 'uzumbank');
    }

    /**
     * Create a new driver instance
     */
    protected function createDriver($driver): PaymentProvider
    {
        return $this->provider($driver);
    }
}
