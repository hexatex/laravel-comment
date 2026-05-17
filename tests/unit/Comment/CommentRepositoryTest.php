<?php

namespace Hexatex\LaravelComment\Tests\Unit\Comment;

use Hexatex\LaravelComment\Comment\Builders\BuilderFactory;
use Hexatex\LaravelComment\Comment\CommentRepository;
use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelComment\Comment\Comment as ConcreteComment;
use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelComment\Factories\CommentFactory;
use Hexatex\LaravelComment\Tests\TestCase;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator as ConcreteLengthAwarePaginator;
use Illuminate\Support\Collection;
use \Mockery;

class CommentRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected $commentRepository;
    protected $builderFactory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->builderFactory = $this->mock(BuilderFactory::class);
        $this->commentRepository = $this->getMockBuilder(CommentRepository::class)
            ->onlyMethods(['getModel', 'create'])
            ->setConstructorArgs([$this->builderFactory])
            ->getMock();
    }

    public function testIndex_hasRowsPerPage()
    {
        $filters = [
            'title' => 'Test Title',
            'descending' => true,
            'page' => 1,
            'rowsPerPage' => 10,
            'sortBy' => 'created_at',
        ];

        $this->testIndex($filters, byCommentable: false);
    }

    public function testIndex_nullRowsPerPage()
    {
        $filters = [
            'title' => 'Test Title',
            'descending' => true,
            'page' => 1,
            'rowsPerPage' => null,
            'sortBy' => 'created_at',
        ];

        $this->testIndex($filters, byCommentable: false);
    }

    public function testIndex_noRowsPerPage()
    {
        $filters = [
            'title' => 'Test Title',
            'descending' => true,
            'page' => 1,
            'sortBy' => 'created_at',
        ];

        $this->testIndex($filters, byCommentable: false);
    }

    public function testIndex_byCommentable()
    {
        $filters = [
            'title' => 'Test Title',
            'descending' => true,
            'page' => 1,
            'sortBy' => 'created_at',
        ];

        $this->testIndex($filters, byCommentable: true);
    }

    public function testStore_withUser()
    {
        $this->testStore(hasAuthor: true);
    }

    public function testStore(bool $hasAuthor = false)
    {
        // Arrange
        $fill = $this->commentFill();
        $comment = $this->mockComment();
        $builder = $this->mockCommentBuilder();
        $author = $hasAuthor ? Mockery::mock(Authenticatable::class) : null;

        // Act
        $this->commentRepository
            ->expects($this->once())
            ->method('create')
            ->willReturn($comment);

        $this->builderFactory
            ->shouldReceive('create')
            ->once()
            ->with($fill, $comment)
            ->andReturn($builder);

        $builder
            ->shouldReceive('forStore')
            ->once()
            ->with($author);

        $comment
            ->shouldReceive('save')
            ->once()
            ->with();

        $result = $this->commentRepository->store($fill, $author);

        // Assert
        $this->assertInstanceOf(Comment::class, $result);
        $this->assertEquals($comment, $result);
    }

    public function testUpdate()
    {
        // Arrange
        $fill = $this->commentFill();
        $comment = $this->mockComment();
        $builder = $this->mockCommentBuilder();

        // Act
        $this->builderFactory
            ->shouldReceive('create')
            ->once()
            ->with($fill, $comment)
            ->andReturn($builder);

        $builder
            ->shouldReceive('forUpdate')
            ->once()
            ->with();

        $comment
            ->shouldReceive('save')
            ->once();

        $this->commentRepository->update($fill, $comment);

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testDestroy()
    {
        // Arrange
        $comment = $this->mockComment();

        // Act
        $comment
            ->shouldReceive('delete')
            ->once();

        $this->commentRepository->destroy($comment);

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testGetModel()
    {
        // Arrange
        $repository = new CommentRepository($this->builderFactory);
        $method = $this->getInaccessibleMethod($repository, 'getModel');

        // Act
        $result = $method->invoke($repository);

        // Assert
        $this->assertEquals(ConcreteComment::class, $result);
    }

    public function testCreate()
    {
        // Arrange
        $repository = $this->getMockBuilder(CommentRepository::class)
            ->onlyMethods(['getModel'])
            ->setConstructorArgs([$this->builderFactory])
            ->getMock();

        $method = $this->getInaccessibleMethod($repository, 'create');

        // Act
        $repository
            ->expects($this->once())
            ->method('getModel')
            ->willReturn(ConcreteComment::class);

        $result = $method->invoke($repository);

        // Assert
        $this->assertInstanceOf(Comment::class, $result);
    }

    /*
     * Protected Methods
     */
    protected function testIndex(array $filters, bool $byCommentable)
    {
        // Arrange
        $comment = $this->mockComment();
        $queryBuilder = $this->mock(\Illuminate\Database\Eloquent\Builder::class);
        $expectedCollection = new Collection([$comment]);
        $expectedLengthAwarePaginator = new ConcreteLengthAwarePaginator(
            $expectedCollection,
            $expectedCollection->count(),
            $filters['rowsPerPage'] ?? config('comment.default-rows-per-page'),
            $filters['page']
        );
        $commentable = $byCommentable ? Mockery::mock(Commentable::class) : null;
        $commentsMorphMany = Mockery::mock(MorphMany::class);

        // Act
        if ($commentable) {
            $commentable->shouldReceive('comments')
                ->once()
                ->with()
                ->andReturn($commentsMorphMany);

            $commentsMorphMany
                ->shouldReceive('filter')
                ->once()
                ->with($filters)
                ->andReturn($queryBuilder);
        } else {
            $this->commentRepository
                ->expects($this->once())
                ->method('create')
                ->willReturn($comment);

            $comment
                ->shouldReceive('newQuery')
                ->once()
                ->andReturn($queryBuilder);

            $queryBuilder
                ->shouldReceive('filter')
                ->once()
                ->with($filters)
                ->andReturn($queryBuilder);
        }

        $queryBuilder
            ->shouldReceive('paginate')
            ->once()
            ->with($filters['rowsPerPage'] ?? config('comment.default-rows-per-page'))
            ->andReturn($expectedLengthAwarePaginator);

        $result = $this->commentRepository->index($filters, $commentable);

        // Assert
        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertCount(1, $result);
        $this->assertTrue($result->contains($comment));
        $this->assertEquals($comment, $result->first());
    }

    protected function mockComment()
    {
        return $this->mock(Comment::class);
    }

    protected function mockCommentBuilder()
    {
        return $this->mock(\Hexatex\LaravelComment\Comment\Builders\Builder::class);
    }

    protected function commentFill()
    {
        return CommentFactory::new()->make()->toArray();
    }
}
