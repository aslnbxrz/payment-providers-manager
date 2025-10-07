<?php

namespace Aslnbxrz\PaymentProviders\Data;

use Spatie\LaravelData\Data;

class PaymentRequest extends Data
{
    public function __construct(
        public string $transactionId,
        public int $amount,
        public string $currency,
        public int $userId,
        public ?string $description = null,
        public ?array $metadata = null,
        public ?string $returnUrl = null,
        public ?string $cancelUrl = null,
        public ?string $callbackUrl = null,
    ) {}

    public function toArray(): array
    {
        return [
            'transaction_id' => $this->transactionId,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'user_id' => $this->userId,
            'description' => $this->description,
            'metadata' => $this->metadata,
            'return_url' => $this->returnUrl,
            'cancel_url' => $this->cancelUrl,
            'callback_url' => $this->callbackUrl,
        ];
    }
}
