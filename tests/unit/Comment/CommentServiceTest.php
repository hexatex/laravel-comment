<?php

namespace Hexatex\LaravelComment\Tests\Unit\Comment;

use Hexatex\LaravelComment\Comment\CommentService;
use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelComment\Comment\Contracts\CommentRepository;
use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelComment\Factories\CommentFactory;
use Hexatex\LaravelComment\Tests\TestCase;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use \Mockery;

class CommentServiceTest extends TestCase
{
    protected $commentRepository;
    protected $commentService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->commentRepository = $this->mock(CommentRepository::class);

        $this->commentService = new CommentService($this->commentRepository);
    }

    public function testIndex()
    {
        // Arrange
        $filters = [
            'descending' => true,
            'page' => 1,
            'rowsPerPage' => 10,
            'sortBy' => 'created_at',
        ];

        $comment = $this->mockComment();
        $collection = new Collection([$comment]);

        $commentable = Mockery::mock(Commentable::class);

        // Act
        $this->commentRepository
            ->shouldReceive('index')
            ->once()
            ->with($filters, $commentable)
            ->andReturn($collection);

        $result = $this->commentService->index($filters, $commentable);

        // Assert
        $this->assertInstanceOf(Collection::class, $result);
        $this->assertCount(1, $result);
        $this->assertTrue($result->contains($comment));
        $this->assertEquals($comment, $result->first());
    }

    public function testStore_hasAuthor()
    {
        $this->testStore(hasAuthor: true);
    }

    public function testStore(bool $hasAuthor = false)
    {
        // Arrange
        $fill = [
            'title' => 'test-title',
            'body' => 'test-body',
        ];
        $comment = $this->mockComment();
        $author = $hasAuthor ? Mockery::mock(Authenticatable::class) : null;

        // Act
        $this->commentRepository
            ->shouldReceive('store')
            ->once()
            ->with($fill, $author)
            ->andReturn($comment);

        $result = $this->commentService->store($fill, $author);

        // Assert
        $this->assertInstanceOf(Comment::class, $result);
        $this->assertEquals($comment, $result);
    }

    public function testUpdate()
    {
        // Arrange
        $fill = [
            'title' => 'test-title',
            'body' => 'test-body',
        ];
        $comment = $this->mockComment();

        // Act
        $this->commentRepository
            ->shouldReceive('update')
            ->once()
            ->with($fill, $comment);

        $this->commentService->update($fill, $comment);

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testDestroy()
    {
        // Arrange
        $comment = $this->mockComment();

        $this->commentRepository
            ->shouldReceive('destroy')
            ->once()
            ->with($comment);

        // Act
        $this->commentService->destroy($comment);

        // Assert
        $this->addToAssertionCount(1);
    }

    protected function mockComment()
    {
        $comment = CommentFactory::new()->make();

        return Mockery::mock($comment);
    }
}
