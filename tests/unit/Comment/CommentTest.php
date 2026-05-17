<?php

namespace Hexatex\LaravelComment\Tests\Unit\Comment;

use Hexatex\LaravelComment\CommentItem\CommentItem;
use Hexatex\LaravelComment\Comment\Comment;
use Hexatex\LaravelComment\Factories\CommentFactory;
use Hexatex\LaravelComment\Tests\TestCase;
use Hexatex\LaravelImage\Factories\ImageFactory;
use Hexatex\LaravelImage\Image\Image;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use \Mockery;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function testCommentTableExists()
    {
        // Act & Assert
        $this->assertTrue(Schema::hasTable('comments'));
    }

    public function testCommentTableExistsWithCorrectColumns()
    {
        // Act
        $tableColumns = Schema::getColumnListing('comments');

        // Assert
        $expectedColumns = [
            'id',
            'content',
            'author_name',
            'author_email',
            'author_ip',
            'author_user_agent',
            'approved',
            'created_at',
            'updated_at',
        ];
        foreach ($expectedColumns as $column) {
            $this->assertContains($column, $tableColumns);
        }
    }

    public function testFillableAttributes()
    {
        // Arrange
        $comment = new Comment();

        // Act
        $fillableAttributes = $comment->getFillable();

        // Assert
        $expectedFillable = [
            'content',
            'approved',
        ];
        $this->assertEquals($expectedFillable, $fillableAttributes);
    }

    public function testCastsAttributes()
    {
        // Arrange
        $comment = new Comment();

        // Act
        $castsAttributes = $comment->getCasts();

        // Assert
        $expectedCasts = [
            'approved' => 'boolean',
        ];
        $this->assertEquals($expectedCasts, $castsAttributes);
    }

    public function testCommentsRelation()
    {
        // Arrange
        $comment = new Comment();

        // Act
        $relation = $comment->comments();

        // Assert
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\MorphMany::class, $relation);
        $this->assertInstanceOf(Comment::class, $relation->getRelated());
        $this->assertEquals('commentable_type', $relation->getMorphType());
    }

    public function testCommentableRelation()
    {
        // Arrange
        $comment = new Comment();

        // Act
        $relation = $comment->commentable();

        // Assert
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\MorphTo::class, $relation);
    }

    public function testAuthorRelation()
    {
        // Arrange
        $comment = new Comment();

        // Act
        $relation = $comment->author();

        // Assert
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\MorphTo::class, $relation);
    }

    public function testCreateComment()
    {
        // Arrange
        $fill = [
            'content' => 'test content',
            'approved' => false,
        ];
        $comment = $this->makeComment($fill);

        // Act
        $comment->save();

        // Assert
        $this->assertNotNull($comment);
        $this->assertEquals('test content', $comment->content);
        $this->assertEquals(false, $comment->approved);
        $this->assertInstanceOf(Comment::class, $comment);
        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function testUpdateComment()
    {
        // Arrange
        $fill = [
            'content' => 'test content',
            'approved' => false,
        ];
        $comment = $this->makeComment($fill);
        $comment->save();

        $updatedData = [
            'content' => 'updated test content',
            'approved' => true,
        ];

        // Act
        $comment->update($updatedData);

        // Assert
        $this->assertEquals('updated test content', $comment->content);
        $this->assertEquals(true, $comment->approved);
        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function testDeleteComment()
    {
        // Arrange
        $fill = [
            'content' => 'updated test content',
        ];
        $comment = $this->makeComment($fill);
        $comment->save();

        // Act
        $comment->delete();

        // Assert
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    /*
     * Protected Methods
     */
    protected function makeComment(array $fill = [])
    {
        $commentable = new Comment($fill);
        $commentable->id = 12345;
        $comment = new Comment($fill);
        $comment->commentable()->associate($commentable);

        return $comment;
    }
}
