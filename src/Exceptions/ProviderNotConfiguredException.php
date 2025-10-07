<?php

namespace Aslnbxrz\PaymentProviders\Exceptions;

use Exception;

class ProviderNotConfiguredException extends Exception
{
    public function __construct(string $provider)
    {
        parent::__construct("Payment provider '{$provider}' is not configured.");
    }
}
