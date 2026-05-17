<?php

namespace Hexatex\LaravelComment\Tests;

use Hexatex\LaravelComment\AdminCommentableResources;
use Hexatex\LaravelComment\Comment\Comment;
use Hexatex\LaravelComment\CommentableModels;
use Hexatex\LaravelComment\LaravelCommentServiceProvider;
use Hexatex\LaravelComment\Tests\TestObjects\TestCommentable;
use Hexatex\LaravelComment\Tests\TestObjects\TestCommentableResource;
use Hexatex\LaravelComment\WebCommentableResources;
use Hexatex\LaravelMisc\AdminAuthenticatableResources;
use Hexatex\LaravelMisc\WebAuthenticatableResources;
use Hexatex\LaravelUser\LaravelUserServiceProvider;
use Hexatex\LaravelUser\User\Resources\Admin\UserResource as AdminUserResource;
use Hexatex\LaravelUser\User\Resources\Web\UserResource;
use Hexatex\LaravelUser\User\User;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Orchestra\Testbench\TestCase as Orchestra;
use \ReflectionClass;

abstract class TestCase extends Orchestra
{
    use DatabaseMigrations;

    protected function getPackageProviders($app)
    {
        return [
            LaravelCommentServiceProvider::class,
            LaravelUserServiceProvider::class,
            \Laravel\Passport\PassportServiceProvider::class,
            \Spatie\Permission\PermissionServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('app.key', 'base64:jqAF7i3K4aZ+6h/jN/jl9ZQRCn1c3LPGACxe+x7FpBQ=');
    }

    protected function getInaccessibleMethod($class, string $methodName)
    {
        $reflection = new ReflectionClass($class);
        $method = $reflection->getMethod($methodName);
        $method->setAccessible(true);

        return $method;
    }

    protected function setUp(): void
    {
        parent::setUp();

        Relation::enforceMorphMap([
            'test-commentable' => TestCommentable::class,
        ]);

        AdminAuthenticatableResources::register(User::class, AdminUserResource::class);
        WebAuthenticatableResources::register(User::class, UserResource::class);
        WebCommentableResources::register(TestCommentable::class, TestCommentableResource::class);
        AdminCommentableResources::register(TestCommentable::class, TestCommentableResource::class);
        CommentableModels::register(TestCommentable::class);
    }

    protected function tearDown(): void
    {
        \Mockery::close();
        parent::tearDown();
    }
}
