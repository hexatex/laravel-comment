<?php

namespace Hexatex\LaravelComment\Factories;

use Hexatex\LaravelComment\Comment\Comment;
use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelComment\Factories\TestCommentableFactory;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition()
    {
        return [
            'content' => $this->faker->sentence,
            'author_name' => $this->faker->name,
            'author_email' => $this->faker->email,
            'author_ip' => $this->faker->sentence,
            'author_user_agent' => $this->faker->sentence,
            'approved' => true,
        ];
    }

    /*
     * States
     */
    public function commentable(Commentable $commentable)
    {
        return $this->afterMaking(function (Comment $comment) use ($commentable) {
            $comment->commentable()->associate($commentable);
        });
    }

    public function approved(bool $approved)
    {
        return $this->state(function (array $attributes) use ($approved) {
            return [
                'approved' => $approved,
            ];
        });
    }

    public function author(?Authenticatable $author)
    {
        return $this->state(function (array $attributes) use ($author) {
            if (!$author) {
                return [];
            }

            return [
                'author_name' => null,
                'author_email' => null,
            ];
        })->afterMaking(function (Comment $comment) use ($author) {
            $comment->author()->associate($author);
        });
    }
}
