<?php

namespace Aslnbxrz\PaymentProviders;

use Aslnbxrz\PaymentProviders\Managers\PaymentProviderManager;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class PaymentProvidersServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('payment-providers-manager')
            ->hasViews()
            ->hasCommand(\Aslnbxrz\PaymentProviders\Commands\PaymentProvidersCommand::class);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(PaymentProviderManager::class);
    }
}
