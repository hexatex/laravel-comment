<?php

namespace Hexatex\LaravelComment\Tests\Unit\Comment\Builders;

use Hexatex\LaravelComment\Comment\Builders\DefaultBuilder;
use Hexatex\LaravelComment\Comment\Comment;
use Hexatex\LaravelComment\Factories\CommentFactory;
use Hexatex\LaravelComment\Tests\TestCase;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelMisc\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use \InvalidArgumentException;
use \Mockery;

class DefaultBuilderTest extends TestCase
{
    protected $author;

    protected function setUp(): void
    {
        parent::setUp();

        $this->author = Mockery::mock(Authenticatable::class);
    }

    public function testForStore_noCommentable()
    {
        $fill = [];

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The commentable id and morph_class fields cannot be null.');

        $this->testForStore($fill);

        $this->fail('An exception should have been thrown.');
    }

    public function testForStore_nullId()
    {
        $fill = [
            'commentable' => [
                'id' => null,
                'morph_class' => 'test-type',
            ],
        ];

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The commentable id and morph_class fields cannot be null.');

        $this->testForStore($fill);

        $this->fail('An exception should have been thrown.');
    }

    public function testForStore_nullType() // todo duplicate this test and test without an author. author_name and author_email should then be set when no author model is associated.
    {
        $fill = [
            // 'author_name' => 'test-name',
            // 'author_email' => 'test-email@test.test',
            'commentable' => [
                'id' => 'test-id',
                'morph_class' => null,
            ],
        ];

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The commentable id and morph_class fields cannot be null.');

        $this->testForStore($fill);

        $this->fail('An exception should have been thrown.');
    }

    public function testForStore_hasCommentableIdAndType()
    {
        $fill = [
            'commentable' => [
                'id' => 'test-id',
                'morph_class' => 'test-type',
            ],
        ];

        $this->testForStore($fill);        
    }

    public function testForUpdate()
    {
        $fill = [];
        $comment = Mockery::mock(Comment::class);
        $builder = new DefaultBuilder($fill, $comment);

        $comment
            ->shouldReceive('fill')
            ->with($fill)
            ->once();

        $builder->forUpdate();

        $this->addToAssertionCount(1);
    }

    /*
     * Protected Methods
     */
    protected function testForStore(array $fill)
    {
        $comment = Mockery::mock(Comment::class);
        $builder = new DefaultBuilder($fill, $comment);
        $commentableMorphTo = Mockery::mock(MorphTo::class);
        $authorMorphTo = Mockery::mock(MorphTo::class);

        $comment
            ->shouldReceive('fill')
            ->with($fill)
            ->once();

        $id = $fill['commentable']['id'] ?? null;
        $type = $fill['commentable']['morph_class'] ?? null;

        if (!empty($id) && !empty($type)) {
            $comment
                ->shouldReceive('commentable')
                ->once()
                ->andReturn($commentableMorphTo);

            $commentableMorphTo
                ->shouldReceive('associateMorph')
                ->with($fill['commentable']['id'] || null, $fill['commentable']['id'] || null)
                ->once();

            $comment
                ->shouldReceive('author')
                ->once()
                ->andReturn($authorMorphTo);

            $authorMorphTo
                ->shouldReceive('associate')
                ->with($this->author);
        }

        $builder->forStore($this->author);

        $this->addToAssertionCount(1);
    }
}
