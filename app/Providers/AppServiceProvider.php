<?php

namespace App\Providers;

use App\Enums\UserRoleEnum;
use App\Models\ActivityLog;
use App\Models\Batch;
use App\Models\Feeding;
use App\Models\Harvest;
use App\Models\Mortality;
use App\Models\Notification;
use App\Models\OperationalCost;
use App\Models\Pond;
use App\Models\PondCondition;
use App\Models\User;
use App\Policies\ActivityLogPolicy;
use App\Policies\BatchPolicy;
use App\Policies\FeedingPolicy;
use App\Policies\HarvestPolicy;
use App\Policies\MortalityPolicy;
use App\Policies\NotificationPolicy;
use App\Policies\OperationalCostPolicy;
use App\Policies\PondPolicy;
use App\Policies\PondConditionPolicy;
use App\Policies\UserPolicy;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use App\Repositories\Contracts\BatchRepositoryInterface;
use App\Repositories\Contracts\FeedingRepositoryInterface;
use App\Repositories\Contracts\HarvestRepositoryInterface;
use App\Repositories\Contracts\MortalityRepositoryInterface;
use App\Repositories\Contracts\NotificationRepositoryInterface;
use App\Repositories\Contracts\OperationalCostRepositoryInterface;
use App\Repositories\Contracts\PondRepositoryInterface;
use App\Repositories\Contracts\PondConditionRepositoryInterface;
use App\Repositories\Contracts\RoleRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\ActivityLogRepository;
use App\Repositories\Eloquent\BatchRepository;
use App\Repositories\Eloquent\FeedingRepository;
use App\Repositories\Eloquent\HarvestRepository;
use App\Repositories\Eloquent\MortalityRepository;
use App\Repositories\Eloquent\NotificationRepository;
use App\Repositories\Eloquent\OperationalCostRepository;
use App\Repositories\Eloquent\PondRepository;
use App\Repositories\Eloquent\PondConditionRepository;
use App\Repositories\Eloquent\RoleRepository;
use App\Repositories\Eloquent\UserRepository;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ActivityLogRepositoryInterface::class, ActivityLogRepository::class);
        $this->app->bind(BatchRepositoryInterface::class, BatchRepository::class);
        $this->app->bind(FeedingRepositoryInterface::class, FeedingRepository::class);
        $this->app->bind(HarvestRepositoryInterface::class, HarvestRepository::class);
        $this->app->bind(MortalityRepositoryInterface::class, MortalityRepository::class);
        $this->app->bind(NotificationRepositoryInterface::class, NotificationRepository::class);
        $this->app->bind(OperationalCostRepositoryInterface::class, OperationalCostRepository::class);
        $this->app->bind(PondRepositoryInterface::class, PondRepository::class);
        $this->app->bind(PondConditionRepositoryInterface::class, PondConditionRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }

    public function boot(): void
    {
        $this->configureDefaults();
        $this->configurePolicies();
        $this->configureListeners();
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    protected function configurePolicies(): void
    {
        Gate::policy(ActivityLog::class, ActivityLogPolicy::class);
        Gate::policy(Batch::class, BatchPolicy::class);
        Gate::policy(Feeding::class, FeedingPolicy::class);
        Gate::policy(Harvest::class, HarvestPolicy::class);
        Gate::policy(Mortality::class, MortalityPolicy::class);
        Gate::policy(Notification::class, NotificationPolicy::class);
        Gate::policy(OperationalCost::class, OperationalCostPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Pond::class, PondPolicy::class);
        Gate::policy(PondCondition::class, PondConditionPolicy::class);

        Gate::define('view-admin-panels', function (User $user): bool {
            return $user->role?->name === UserRoleEnum::OWNER->value;
        });

        Gate::define('manage-operations', function (User $user): bool {
            return in_array($user->role?->name, [
                UserRoleEnum::OWNER->value,
                UserRoleEnum::SUPERVISOR->value,
            ], true);
        });
    }

    protected function configureListeners(): void
    {
        Event::listen(Login::class, [\App\Listeners\LogAuthenticationActivity::class, 'handle']);
        Event::listen(Logout::class, [\App\Listeners\LogAuthenticationActivity::class, 'handle']);
    }
}
