<?php

namespace Aslnbxrz\PaymentProviders\Facades;

use Aslnbxrz\PaymentProviders\Contracts\PaymentProvider;
use Aslnbxrz\PaymentProviders\Managers\PaymentProviderManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static PaymentProvider provider(string $name)
 * @method static array getAvailableProviders()
 * @method static array getConfiguredProviders()
 * @method static bool hasProvider(string $name)
 * @method static void registerProvider(string $name, string $providerClass)
 * @method static void extend(string $name, string $providerClass)
 * @method static array getProviderConfig(string $name)
 * @method static PaymentProvider|null getDefaultProvider()
 *
 * @see \Aslnbxrz\PaymentProviders\Managers\PaymentProviderManager
 */
class PaymentProviders extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PaymentProviderManager::class;
    }
}
