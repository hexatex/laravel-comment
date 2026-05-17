<?php

namespace Hexatex\LaravelComment\Comment\Builders;

use \InvalidArgumentException;
use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelMisc\Patterns\Builder as BaseBuilder;
use \Auth;

class DefaultBuilder extends BaseBuilder implements Builder
{
    public function __construct(array $fill, Comment $model)
    {
        $this->fill = $fill;
        $this->model = $model;
    }

    /**
     * The 'commentable' id and morph_class are required in the fill array.
     * 
     * @throws InvalidArgumentException
     */
    public function forStore(?Authenticatable $author): void
    {
        $this->fill();
        $this->associateMorph('commentable');
        $this->associate('author', $author, nullable: true);

        if (!$author) {
            $this->set('author_name');
            $this->set('author_email');
        }
    }

    public function forUpdate(): void
    {
        $this->fill();
        $this->set('author_name', required: false);
        $this->set('author_email', required: false);
    }
}
