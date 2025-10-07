<?php

namespace Aslnbxrz\PaymentProviders\Data;

use Spatie\LaravelData\Data;

class PaymentResponse extends Data
{
    public function __construct(
        public bool $success,
        public string $transactionId,
        public string $status,
        public ?string $paymentUrl = null,
        public ?string $message = null,
        public ?array $data = null,
        public ?string $providerTransactionId = null,
        public ?array $errors = null,
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'transaction_id' => $this->transactionId,
            'status' => $this->status,
            'payment_url' => $this->paymentUrl,
            'message' => $this->message,
            'data' => $this->data,
            'provider_transaction_id' => $this->providerTransactionId,
            'errors' => $this->errors,
        ];
    }
}
