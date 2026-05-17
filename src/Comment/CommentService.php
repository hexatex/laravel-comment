<?php

namespace Hexatex\LaravelComment\Comment;

use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelComment\Comment\Contracts\CommentRepository;
use Hexatex\LaravelComment\Comment\Contracts\CommentService as CommentServiceContract;
use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelService\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CommentService extends Service implements CommentServiceContract
{
    public function __construct(CommentRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return Comment[]|LengthAwarePaginator|Collection
     */
    public function index(array $filters, ?Commentable $commentable): LengthAwarePaginator|Collection
    {
        return $this->repository->index($filters, $commentable);
    }

    public function store(array $fill, ?Authenticatable $author): Comment
    {
        return $this->repository->store($fill, $author);
    }

    public function update(array $fill, Comment $comment): void
    {
        $this->repository->update($fill, $comment);
    }

    public function destroy(Comment $comment): void
    {
        $this->repository->destroy($comment);
    } 
}
