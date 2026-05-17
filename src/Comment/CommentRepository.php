<?php

namespace Hexatex\LaravelComment\Comment;

use Hexatex\LaravelComment\Comment\Builders\BuilderFactory;
use Hexatex\LaravelComment\Comment\Comment as ConcreteComment;
use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelComment\Comment\Contracts\CommentRepository as CommentRepositoryContract;
use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CommentRepository implements CommentRepositoryContract
{
    protected $builderFactory;

    public function __construct(BuilderFactory $builderFactory)
    {
        $this->builderFactory = $builderFactory;
    }

    /**
     * @return Comment[]|LengthAwarePaginator|Collection
     */
    public function index(array $filters, ?Commentable $commentable): LengthAwarePaginator|Collection
    {
        $rowsPerPage = $filters['rowsPerPage'] ?? config('comment.default-rows-per-page');

        $query = $commentable ? $commentable->comments() : $this->create()->newQuery();

        return $query->filter($filters)->paginate($rowsPerPage);
    }

    public function store(array $fill, ?Authenticatable $author): Comment
    {
        // Todo, I need to set the author_ip and author_user_agent. Should that happen on update also? maybe not.
        $comment = $this->create();
        $builder = $this->builderFactory->create($fill, $comment);
        $builder->forStore($author);
        $comment->save();

        return $comment;
    }

    public function update(array $fill, Comment $comment): void
    {
        $builder = $this->builderFactory->create($fill, $comment);
        $builder->forUpdate();
        $comment->save();
    }

    public function destroy(Comment $comment): void
    {
        $comment->delete();
    }

    /*
     * Protected Methods
     */
    protected function getModel(): string
    {
        return ConcreteComment::class;
    }

    protected function create(): Comment
    {
        return new ($this->getModel());
    }
}
