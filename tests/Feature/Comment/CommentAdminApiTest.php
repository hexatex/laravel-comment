<?php

namespace Hexatex\LaravelComment\Tests\Feature\Comment;

use Hexatex\LaravelComment\Comment\Resources\Admin\CommentResource;
use Hexatex\LaravelComment\Factories\CommentFactory;
use Hexatex\LaravelComment\Factories\TestCommentableFactory;
use Hexatex\LaravelComment\Tests\FeatureTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CommentAdminApiTest extends FeatureTestCase
{
    use RefreshDatabase;

    public function testGetComment()
    {
        $commentable = TestCommentableFactory::new()->create();
        $comment = CommentFactory::new()->author($this->user)->commentable($commentable)->create();

        $response = $this->getJson("admin/api/comment/{$comment->id}");

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'morph_class',
                    'content',
                    'author_name',
                    'author_email',
                    'author_ip',
                    'author_user_agent',
                    'approved',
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
                        'email',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ])->assertJsonFragment([
                'id' => $comment->id,
                'morph_class' => $comment->getMorphClass(),
                'content' => $comment->content,
                'author_name' => $comment->author_name,
                'author_email' => $comment->author_email,
                'author_ip' => $comment->author_ip,
                'author_user_agent' => $comment->author_user_agent,
                'approved' => $comment->approved,
                'created_at' => $comment->created_at,
                'updated_at' => $comment->updated_at,
            ])->assertJsonFragment([
                'id' => $this->user->id,
                'morph_class' => $this->user->getMorphClass(),
                'name' => $this->user->name,
                'email' => $this->user->email,
                'created_at' => $this->user->created_at,
                'updated_at' => $this->user->updated_at,
            ]);
    }

    public function testUpdateComment(bool $hasAuthor = true, bool $approved = false)
    {
        $commentable = TestCommentableFactory::new()->create();

        $author = $hasAuthor ? $this->user : null;
        $comment = CommentFactory::new()->author($author)->commentable($commentable)->approved($approved)->create();

        $fillComment = CommentFactory::new()->make();

        $fill = $this->resourceToArray(new CommentResource($fillComment));
        $fill['approved'] = $approved;

        $response = $this->putJson("admin/api/comment/{$comment->id}", $fill);

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'morph_class',
                    'content',
                    'author_name',
                    'author_email',
                    'author_ip',
                    'author_user_agent',
                    'approved',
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
                    'email' => $this->user->email,
                    'created_at' => $this->user->created_at,
                    'updated_at' => $this->user->updated_at,
                ])->assertJsonFragment([
                    'id' => $comment->id,
                    'morph_class' => $comment->getMorphClass(),
                    'content' => $fill['content'],
                    'author_name' => null,
                    'author_email' => null,
                    'approved' => $fill['approved'],
                ]);
        } else {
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
                    'morph_class' => $comment->getMorphClass(),
                    'content' => $fill['content'],
                    'author_name' => $fill['author_name'],
                    'author_email' => $fill['author_email'],
                    'approved' => $fill['approved'],
                ]);
        }
    }

    public function testUpdateComment_noAuthor_approved()
    {
        $this->testUpdateComment(hasAuthor: false, approved: true);
    }

    public function testDestroyComment()
    {
        $commentable = TestCommentableFactory::new()->create();
        $comment = CommentFactory::new()->author($this->user)->commentable($commentable)->create();

        $response = $this->deleteJson("admin/api/comment/{$comment->id}");

        $response->assertSuccessful()->assertJsonStructure([]);

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
