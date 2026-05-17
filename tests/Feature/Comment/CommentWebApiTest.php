<?php

namespace Hexatex\LaravelComment\Tests\Feature\Comment;

use Hexatex\LaravelComment\Comment\Resources\Web\CommentResource;
use Hexatex\LaravelComment\Factories\CommentFactory;
use Hexatex\LaravelComment\Factories\TestCommentableFactory;
use Hexatex\LaravelComment\Tests\FeatureTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CommentWebApiTest extends FeatureTestCase
{
    use RefreshDatabase;

    public function testGetComment()
    {
        $commentable = TestCommentableFactory::new()->create();
        $comment = CommentFactory::new()->author($this->user)->commentable($commentable)->create();

        $response = $this->getJson("api/comment/{$comment->id}");

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'morph_class',
                    'content',
                    'author_name',
                    'created_at',
                    'updated_at',
                    'commentable' => [
                        'id',
                        'morph_class',
                        'created_at',
                        'updated_at',
                    ],
                    'author' => [
                        'id',
                        'morph_class',
                        'name',
                        'created_at',
                    ],
                ],
            ])->assertJsonFragment([
                'id' => $comment->id,
                'morph_class' => $comment->getMorphClass(),
                'content' => $comment->content,
                'author_name' => null,
            ]);
    }

    public function testStoreComment(bool $hasAuthor = true)
    {
        $hasAuthor
            ? $this->login()
            : $this->logout();

        $commentable = TestCommentableFactory::new()->create();

        $fillComment = CommentFactory::new()->commentable($commentable)->make();

        $fill = $this->resourceToArray(new CommentResource($fillComment));
        $fill['author_email'] = $fillComment->author_email;

        $response = $this->postJson("api/comment", $fill);

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'morph_class',
                    'content',
                    'author_name',
                    'created_at',
                    'updated_at',
                    'commentable' => [
                        'id',
                        'morph_class',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ])->assertJsonFragment([
                'id' => $commentable->id,
                'morph_class' => $commentable->getMorphClass(),
            ]);

        $data = $response->getData()->data;

        if ($hasAuthor) {
            $this->assertDatabaseHas('comments', ['id' => $data->id, 'author_email' => null]);

            $response->assertSuccessful()
                ->assertJsonStructure([
                    'data' => [
                        'author' => [
                            'id',
                            'morph_class',
                            'name',
                            'created_at',
                        ],
                    ],
                ])->assertJsonFragment([
                    'id' => $this->user->id,
                    'morph_class' => $this->user->getMorphClass(),
                    'name' => $this->user->name,
                    'created_at' => $this->user->created_at,
                ])->assertJsonFragment([
                    'morph_class' => $fill['morph_class'],
                    'content' => $fill['content'],
                    'author_name' => null,
                ]);
        } else {
            $this->assertDatabaseHas('comments', ['id' => $data->id, 'author_email' => $fill['author_email']]);

            $response->assertSuccessful()
                ->assertJsonStructure([
                    'data' => [
                        'author',
                    ],
                ])->assertJsonFragment([
                    'id' => $commentable->id,
                    'morph_class' => $commentable->getMorphClass(),
                    'author' => null,
                ])->assertJsonFragment([
                    'morph_class' => $fill['morph_class'],
                    'content' => $fill['content'],
                    'author_name' => $fill['author_name'],
                ]);
        }

        $this->login();
    }

    public function testStoreComment_noAuthor()
    {
        $this->testStoreComment(hasAuthor: false);
    }

    public function testUpdateComment(bool $hasAuthor = true)
    {
        $hasAuthor
            ? $this->login()
            : $this->logout();

        $commentable = TestCommentableFactory::new()->create();

        $comment = $hasAuthor
            ? CommentFactory::new()->author($this->user)->commentable($commentable)->create()
            : CommentFactory::new()->commentable($commentable)->create();

        $fillComment = CommentFactory::new()->make();

        $fill = $this->resourceToArray(new CommentResource($fillComment));
        $fill['author_email'] = $fillComment->author_email;

        $response = $this->putJson("api/comment/{$comment->id}", $fill);

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'morph_class',
                    'content',
                    'author_name',
                    'created_at',
                    'updated_at',
                    'commentable' => [
                        'id',
                        'morph_class',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ])->assertJsonFragment([
                'id' => $commentable->id,
                'morph_class' => $commentable->getMorphClass(),
            ]);

        $data = $response->getData()->data;

        if ($hasAuthor) {
            $this->assertDatabaseHas('comments', ['id' => $data->id, 'author_email' => null]);

            $response->assertSuccessful()
                ->assertJsonStructure([
                    'data' => [
                        'author' => [
                            'id',
                            'morph_class',
                            'name',
                            'created_at',
                        ],
                    ],
                ])->assertJsonFragment([
                    'id' => $this->user->id,
                    'morph_class' => $this->user->getMorphClass(),
                    'name' => $this->user->name,
                    'created_at' => $this->user->created_at,
                ])->assertJsonFragment([
                    'id' => $comment->id,
                    'morph_class' => $fill['morph_class'],
                    'content' => $fill['content'],
                    'author_name' => null,
                ]);
        } else {
            $this->assertDatabaseHas('comments', ['id' => $data->id, 'author_email' => $comment->author_email]);

            $response->assertSuccessful()
                ->assertJsonStructure([
                    'data' => [
                        'author',
                    ],
                ])->assertJsonFragment([
                    'id' => $commentable->id,
                    'morph_class' => $commentable->getMorphClass(),
                    'author' => null,
                ])->assertJsonFragment([
                    'id' => $comment->id,
                    'morph_class' => $fill['morph_class'],
                    'content' => $fill['content'],
                    'author_name' => $comment->author_name,
                ]);
        }

        $this->login();
    }

    public function testUpdateComment_noAuthor()
    {
        $this->testUpdateComment(hasAuthor: false);
    }

    public function testDestroyComment()
    {
        $commentable = TestCommentableFactory::new()->create();
        $comment = CommentFactory::new()->author($this->user)->commentable($commentable)->create();

        $response = $this->deleteJson("api/comment/{$comment->id}");

        $response->assertSuccessful()->assertJsonStructure([]);

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
