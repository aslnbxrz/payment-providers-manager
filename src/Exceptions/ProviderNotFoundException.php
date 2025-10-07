<?php

namespace Aslnbxrz\PaymentProviders\Exceptions;

use Exception;

class ProviderNotFoundException extends Exception
{
    public function __construct(string $provider)
    {
        parent::__construct("Payment provider '{$provider}' not found.");
    }
}
