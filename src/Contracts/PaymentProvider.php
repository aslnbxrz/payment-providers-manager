<?php

namespace Aslnbxrz\PaymentProviders\Contracts;

use Aslnbxrz\PaymentProviders\Data\PaymentRequest;
use Aslnbxrz\PaymentProviders\Data\PaymentResponse;
use Aslnbxrz\PaymentProviders\Data\PaymentStatusRequest;
use Aslnbxrz\PaymentProviders\Data\PaymentStatusResponse;
use Aslnbxrz\PaymentProviders\Data\PaymentCancelRequest;
use Aslnbxrz\PaymentProviders\Data\PaymentCancelResponse;

interface PaymentProvider
{
    /**
     * Get the provider name
     */
    public function getName(): string;

    /**
     * Get the provider display name
     */
    public function getDisplayName(): string;

    /**
     * Check if the provider is configured
     */
    public function isConfigured(): bool;

    /**
     * Create a payment request
     */
    public function createPayment(PaymentRequest $request): PaymentResponse;

    /**
     * Check payment status
     */
    public function checkPaymentStatus(PaymentStatusRequest $request): PaymentStatusResponse;

    /**
     * Cancel a payment
     */
    public function cancelPayment(PaymentCancelRequest $request): PaymentCancelResponse;

    /**
     * Generate payment URL for redirect
     */
    public function generatePaymentUrl(array $params): string;

    /**
     * Handle webhook/callback
     */
    public function handleWebhook(array $data): PaymentResponse;

    /**
     * Validate webhook signature
     */
    public function validateWebhookSignature(array $data, string $signature): bool;

    /**
     * Get provider redirect URL for UI
     */
    public function getRedirectUrl(array $params): string;
}
