<?php

namespace Hexatex\LaravelComment\Comment\Contracts;

use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelMisc\Contracts\Model;
use Illuminate\Contracts\Database\Query\Builder;

/**
 * @property int $id
 * @property string|null $content
 * @property string|null $author_name
 * @property string|null $author_email
 * @property string|null $author_ip
 * @property string|null $author_user_agent
 * @property bool $approved
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * Relationships
 * @property-read Commentable $commentable
 * @property-read Authenticatable|null $author
 */
interface Comment extends Model, Commentable
{
    public function commentable(): Builder;
    public function author(): Builder;
}
