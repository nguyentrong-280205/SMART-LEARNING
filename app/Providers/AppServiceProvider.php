<?php

namespace App\Providers;

use App\Models\Lesson;
use App\Models\Subject;
use App\Policies\LessonPolicy;
use App\Policies\SubjectPolicy;
use Illuminate\Database\Connectors\SqlServerConnector;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use PDO;

class CustomSqlServerConnector extends SqlServerConnector
{
    protected $options = [
        PDO::ATTR_CASE => PDO::CASE_NATURAL,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_ORACLE_NULLS => PDO::NULL_NATURAL,
    ];
}

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('db.connector.sqlsrv', function () {
            return new CustomSqlServerConnector;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Subject::class, SubjectPolicy::class);
        Gate::policy(Lesson::class, LessonPolicy::class);
    }
}
