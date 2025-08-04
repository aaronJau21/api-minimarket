<?php

namespace App\Providers;

use App\Interface\IRepository\Category\ICategoryRepository;
use App\Interface\IRepository\User\IUserRepository;
use App\Interface\IServices\Auth\IAuthService;
use App\Interface\IServices\Category\ICategoryService;
use App\Repository\Category\CategoryRepository;
use App\Repository\User\UserRepository;
use App\Services\Auth\LoginService;
use App\Services\Category\CategoryService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IUserRepository::class, UserRepository::class);
        $this->app->bind(IAuthService::class, LoginService::class);

        $this->app->bind(ICategoryRepository::class, CategoryRepository::class);
        $this->app->bind(ICategoryService::class, CategoryService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
