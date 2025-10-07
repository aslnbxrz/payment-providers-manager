<?php

namespace Aslnbxrz\PaymentProviders\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentProviderWasCalled
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $providerName,
        public string $providerClass
    ) {}

    public function extendPaymentProvider(string $name, string $providerClass): void
    {
        // This method will be called by provider packages
        // The PaymentProviderManager will handle the actual registration
    }
}
