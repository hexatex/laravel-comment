<?php

namespace Hexatex\LaravelComment;

use Hexatex\LaravelComment\Comment\Builders\Builder;
use Hexatex\LaravelComment\Comment\Builders\BuilderFactory;
use Hexatex\LaravelComment\Comment\Builders\DefaultBuilder;
use Hexatex\LaravelComment\Comment\Builders\DefaultBuilderFactory;
use Hexatex\LaravelComment\Comment\Comment as ConcreteComment;
use Hexatex\LaravelComment\Comment\CommentRepository as ConcreteCommentRepository;
use Hexatex\LaravelComment\Comment\CommentService as ConcreteCommentService;
use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelComment\Comment\Contracts\CommentRepository;
use Hexatex\LaravelComment\Comment\Contracts\CommentService;
use Hexatex\LaravelComment\CommentableModels;
use Hexatex\LaravelComment\Tests\TestObjects\TestCommentable;
use Hexatex\LaravelUser\User\User;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class LaravelCommentServiceProvider extends ServiceProvider
{
    /**
     * Perform post-registration booting of services.
     *
     * @return void
     */
    public function boot(): void
    {
        // $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'hexatex');
        // $this->loadViewsFrom(__DIR__.'/../resources/views', 'hexatex');

        Relation::enforceMorphMap(['laravel-comment' => ConcreteComment::class]);

        Route::macro('bindCommentModel', function () {
            Route::model('comment', ConcreteComment::class);
        });

        $this->loadRoutesFrom(__DIR__.'/../routes/comment.php');

        // Publishing is only necessary when using the CLI.
        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
            $this->bootForConsole();

            if ($this->app->environment('testing')) {
                $this->loadMigrationsFrom(__DIR__.'/../database/migrations/testing');
            }
        }
    }

    /**
     * Register any package services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/comment.php', 'comment');

        $this->app->bind(Comment::class, ConcreteComment::class);
        $this->app->bind(CommentRepository::class, ConcreteCommentRepository::class);
        $this->app->bind(CommentService::class, ConcreteCommentService::class);
        $this->app->bind(Builder::class, DefaultBuilder::class);
        $this->app->bind(BuilderFactory::class, DefaultBuilderFactory::class);

        CommentableModels::register(ConcreteComment::class);
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }

    /**
     * Console-specific booting.
     *
     * @return void
     */
    protected function bootForConsole(): void
    {
        // Publishing the configuration file.
        $this->publishes([
            __DIR__.'/../config/comment.php' => config_path('comment.php'),
        ], 'laravel-comment.config');

        // Publishing the views.
        /*$this->publishes([
            __DIR__.'/../resources/views' => base_path('resources/views/vendor/hexatex'),
        ], 'laravel-comment.views');*/

        // Publishing assets.
        /*$this->publishes([
            __DIR__.'/../resources/assets' => public_path('vendor/hexatex'),
        ], 'laravel-comment.assets');*/

        // Publishing the translation files.
        /*$this->publishes([
            __DIR__.'/../resources/lang' => resource_path('lang/vendor/hexatex'),
        ], 'laravel-comment.lang');*/

        // Registering package commands.
        // $this->commands([]);
    }
}
