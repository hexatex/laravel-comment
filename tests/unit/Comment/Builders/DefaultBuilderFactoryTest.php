<?php

namespace Hexatex\LaravelComment\Tests\Unit\Comment\Builders;

use Hexatex\LaravelComment\Comment\Builders\DefaultBuilder;
use Hexatex\LaravelComment\Comment\Builders\DefaultBuilderFactory;
use Hexatex\LaravelComment\Factories\CommentFactory;
use Hexatex\LaravelComment\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DefaultBuilderFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function testCreate()
    {
        // Arrange
        $fill = CommentFactory::new()->make()->toArray();
        $comment = CommentFactory::new()->make();

        $builderFactory = new DefaultBuilderFactory();

        // Act
        $resizer = $builderFactory->create($fill, $comment);

        // Assert
        $this->assertInstanceOf(DefaultBuilder::class, $resizer);
    }
}
