<?php

namespace Aslnbxrz\PaymentProviders\Commands;

use Illuminate\Console\Command;

class PaymentProvidersCommand extends Command
{
    public $signature = 'payment-providers:list';

    public $description = 'List all available payment providers';

    public function handle(): int
    {
        $this->info('Available Payment Providers:');
        $this->newLine();

        $providers = \Aslnbxrz\PaymentProviders\Facades\PaymentProviders::getAvailableProviders();
        $configured = \Aslnbxrz\PaymentProviders\Facades\PaymentProviders::getConfiguredProviders();

        foreach ($providers as $name) {
            $isConfigured = in_array($name, array_keys($configured));
            $status = $isConfigured ? '<fg=green>✓ Configured</>' : '<fg=red>✗ Not Configured</>';
            
            $this->line("- {$name} {$status}");
        }

        $this->newLine();
        $defaultProvider = \Aslnbxrz\PaymentProviders\Facades\PaymentProviders::getDefaultProvider();
        
        if ($defaultProvider) {
            $this->info("Default Provider: {$defaultProvider->getName()}");
        } else {
            $this->warn('No default provider configured');
        }

        return self::SUCCESS;
    }
}
