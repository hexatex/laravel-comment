<?php

namespace Hexatex\LaravelComment\Http\Controllers\Web\Api;

use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelComment\Comment\Contracts\CommentService;
use Hexatex\LaravelComment\Comment\Requests\Web\StoreRequest;
use Hexatex\LaravelComment\Comment\Requests\Web\UpdateRequest;
use Hexatex\LaravelComment\Comment\Requests\Web\IndexRequest;
use Hexatex\LaravelComment\Comment\Resources\Web\CommentResource;
use Hexatex\LaravelMisc\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use \Auth;

class CommentController extends Controller
{
    protected $indexLoad = ['author'];
    protected $load = ['author', 'commentable'];

    public function __construct(CommentService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function index(IndexRequest $request): AnonymousResourceCollection
    {
        $comments = $this->service->index($request->validated());

        $this->indexLoad($comments);

        return CommentResource::collection($comments);
    }

    public function get(Comment $comment): CommentResource
    {
        $this->load($comment);

        return new CommentResource($comment);
    }

    public function store(StoreRequest $request): CommentResource
    {
        $this->db->transaction(function () use ($request, &$comment) {
            $comment = $this->service->store($request->validated(), Auth::user());
        });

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
