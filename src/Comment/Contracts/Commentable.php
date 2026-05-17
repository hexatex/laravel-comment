<?php

namespace Hexatex\LaravelComment\Comment\Contracts;

use Hexatex\LaravelMisc\Contracts\Model;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * 
 * Relationships
 * @property-read Comment[]|Collection $comments
 */
interface Commentable extends Model
{
    public function comments(): Builder;
}
