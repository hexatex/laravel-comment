<?php

namespace Hexatex\LaravelComment\Http\Controllers\Admin\Api;

use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelComment\Comment\Contracts\CommentService;
use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelComment\Comment\Requests\Admin\UpdateRequest;
use Hexatex\LaravelComment\Comment\Requests\Admin\IndexRequest;
use Hexatex\LaravelComment\Comment\Resources\Admin\CommentResource;
use Hexatex\LaravelMisc\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    protected $indexLoad = ['commentable', 'author'];
    protected $load = ['commentable', 'author'];

    public function __construct(CommentService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function index(IndexRequest $request, ?Commentable $commentable = null): AnonymousResourceCollection
    {
        $comments = $this->service->index($request->validated(), $commentable);

        $this->indexLoad($comments);

        return CommentResource::collection($comments);
    }

    public function get(Comment $comment): CommentResource
    {
        $this->load($comment);

        return new CommentResource($comment);
    }

    public function update(UpdateRequest $request, Comment $comment): CommentResource
    {
        $this->db->transaction(function () use ($request, $comment) {
            $this->service->update($request->validated(), $comment);
        });

        $this->load($comment);

        return new CommentResource($comment);
    }

    public function destroy(Comment $comment): JsonResponse
    {
        $this->db->transaction(function () use ($comment) {
            $this->service->destroy($comment);
        });

        return response()->json();
    }
}
