<?php

namespace Aslnbxrz\PaymentProviders\Data;

use Spatie\LaravelData\Data;

class PaymentCancelRequest extends Data
{
    public function __construct(
        public string $transactionId,
        public ?string $providerTransactionId = null,
        public ?string $reason = null,
    ) {}

    public function toArray(): array
    {
        return [
            'transaction_id' => $this->transactionId,
            'provider_transaction_id' => $this->providerTransactionId,
            'reason' => $this->reason,
        ];
    }
}
