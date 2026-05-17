<?php

namespace Hexatex\LaravelComment\Factories;

use Hexatex\LaravelComment\Tests\TestObjects\TestCommentable;
use Illuminate\Database\Eloquent\Factories\Factory;

class TestCommentableFactory extends Factory
{
    protected $model = TestCommentable::class;

    public function definition()
    {
        return [];
    }
}
