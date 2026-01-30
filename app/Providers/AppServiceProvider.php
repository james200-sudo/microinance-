<?php

namespace App\Providers;

use App\Models\Account;
use App\Models\Credit;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Client;
use App\Policies\AccountPolicy;
use App\Policies\CreditPolicy;
use App\Policies\TransactionPolicy;
use App\Policies\UserPolicy;
use App\Policies\ClientPolicy;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered as singletons.
     *
     * @var array
     */
    public $singletons = [
        //
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
        \Illuminate\Pagination\Paginator::useTailwind();
    }

    /**
     * Register the application's policies.
     */
    public function registerPolicies(): void
    {
        // Register all authorization policies
        \Illuminate\Support\Facades\Gate::policy(User::class, UserPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(Account::class, AccountPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(Transaction::class, TransactionPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(Credit::class, CreditPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(Client::class, ClientPolicy::class);
    }
}
