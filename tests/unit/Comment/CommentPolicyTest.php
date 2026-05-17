<?php

namespace Hexatex\LaravelComment\Tests\Unit\Comment;

use Hexatex\LaravelComment\Factories\CommentFactory;
use Hexatex\LaravelComment\Comment\CommentPolicy;
use Hexatex\LaravelComment\Tests\TestCase;
use Hexatex\LaravelUser\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use \Mockery;

class CommentPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $otherUser;
    protected $unownedComment;
    protected $ownedComment;
    protected $userWrongType;
    protected $wrongUserTypeComment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = UserFactory::new()->make();
        $this->user = Mockery::mock($this->user)->makePartial();
        $this->user->id = 1000;

        $this->otherUser = UserFactory::new()->make();
        $this->otherUser = Mockery::mock($this->otherUser)->makePartial();
        $this->otherUser->id = $this->user->id + 20;

        $this->unownedComment = CommentFactory::new()->make();
        $this->unownedComment->author()->associate($this->otherUser);
        $this->unownedComment = Mockery::mock($this->unownedComment)->makePartial();

        $this->ownedComment = CommentFactory::new()->make();
        $this->ownedComment->author()->associate($this->user);
        $this->ownedComment = Mockery::mock($this->ownedComment)->makePartial();

        $this->userWrongType = UserFactory::new()->make();
        $this->userWrongType = Mockery::mock($this->userWrongType)->makePartial();
        $this->userWrongType->id = $this->user->id;
        $this->userWrongType->type = $this->user->type . '-unknown-type';

        $this->wrongUserTypeComment = CommentFactory::new()->make();
        $this->wrongUserTypeComment->author()->associate($this->userWrongType);
        $this->wrongUserTypeComment = Mockery::mock($this->wrongUserTypeComment)->makePartial();

        $this->unapprovedComment = CommentFactory::new()->approved(false)->make();
        $this->unapprovedComment->author()->associate($this->otherUser);
        $this->unapprovedComment = Mockery::mock($this->unapprovedComment)->makePartial();

        $this->unapprovedAuthoredComment = CommentFactory::new()->approved(false)->make();
        $this->unapprovedAuthoredComment->author()->associate($this->user);
        $this->unapprovedAuthoredComment = Mockery::mock($this->unapprovedAuthoredComment)->makePartial();
    }

    public function testView_withUser_approved()
    {
        // Arrange
        $policy = new CommentPolicy($this->user, $this->unownedComment);

        // Act
        $result = $policy->view();

        // Assert
        $this->assertTrue($result);
    }

    public function testView_withUser_unapproved_hasUnapprovedPermission()
    {
        // Arrange
        $policy = new CommentPolicy($this->user, $this->unapprovedComment);

        // Act
        $this->user
            ->shouldReceive('hasPermissionTo')
            ->with('comment.view-unapproved')
            ->once()
            ->andReturn(true);

        $result = $policy->view();

        // Assert
        $this->assertTrue($result);
    }

    public function testView_withUser_unapproved_noUnapprovedPermission()
    {
        // Arrange
        $policy = new CommentPolicy($this->user, $this->unapprovedComment);

        // Act
        $this->user
            ->shouldReceive('hasPermissionTo')
            ->with('comment.view-unapproved')
            ->once()
            ->andReturn(false);

        $result = $policy->view();

        // Assert
        $this->assertFalse($result);
    }

    public function testView_noUser_approved()
    {
        // Arrange
        $policy = new CommentPolicy(null, $this->unownedComment);

        // Act
        $result = $policy->view();

        // Assert
        $this->assertTrue($result);
    }

    public function testView_noUser_unapproved()
    {
        // Arrange
        $policy = new CommentPolicy(null, $this->unapprovedComment);

        // Act
        $result = $policy->view();

        // Assert
        $this->assertFalse($result);
    }

    public function testView_userAuthored_unapproved()
    {
        // Arrange
        $policy = new CommentPolicy($this->user, $this->unapprovedAuthoredComment);

        // Act
        $result = $policy->view();

        // Assert
        $this->assertTrue($result);
    }

    public function testView_userAuthored_approved()
    {
        // Arrange
        $policy = new CommentPolicy($this->user, $this->ownedComment);

        // Act
        $result = $policy->view();

        // Assert
        $this->assertTrue($result);
    }

    public function testUpdate_noUser()
    {
        $this->testUpdateOrDestroy_noUser('update');
    }

    public function testUpdate_withPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'update',
            userIdMatches: false,
            userTypeMatches: false,
            hasPermission: true,
            hasOwnershipPermission: false,
        );

        // Assert
        $this->assertTrue($result);
    }

    public function testUpdate_noPermission_hasOwnership_hasOwnershipPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'update',
            userIdMatches: true,
            userTypeMatches: true,
            hasPermission: false,
            hasOwnershipPermission: true,
        );

        // Assert
        $this->assertTrue($result);
    }

    public function testUpdate_noPermission_hasOwnership_noOwnershipPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'update',
            userIdMatches: true,
            userTypeMatches: true,
            hasPermission: false,
            hasOwnershipPermission: false,
        );

        // Assert
        $this->assertFalse($result);
    }

    public function testUpdate_noPermission_noOwnership_hasOwnershipPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'update',
            userIdMatches: false,
            userTypeMatches: false,
            hasPermission: false,
            hasOwnershipPermission: true,
        );

        // Assert
        $this->assertFalse($result);
    }

    public function testUpdate_noPermission_noOwnership_noOwnershipPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'update',
            userIdMatches: false,
            userTypeMatches: false,
            hasPermission: false,
            hasOwnershipPermission: false,
        );

        // Assert
        $this->assertFalse($result);
    }

    public function testUpdate_noPermission_hasOwnershipPermission_userTypeNotMatching()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'update',
            userIdMatches: true,
            userTypeMatches: false,
            hasPermission: false,
            hasOwnershipPermission: true,
        );

        // Assert
        $this->assertFalse($result);
    }

    public function testDestroy_noUser()
    {
        $this->testUpdateOrDestroy_noUser('destroy');
    }

    public function testDestroy_withPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'destroy',
            userIdMatches: false,
            userTypeMatches: false,
            hasPermission: true,
            hasOwnershipPermission: false,
        );

        // Assert
        $this->assertTrue($result);
    }

    public function testDestroy_noPermission_hasOwnership_hasOwnershipPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'destroy',
            userIdMatches: true,
            userTypeMatches: true,
            hasPermission: false,
            hasOwnershipPermission: true,
        );

        // Assert
        $this->assertTrue($result);
    }

    public function testDestroy_noPermission_hasOwnership_noOwnershipPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'destroy',
            userIdMatches: true,
            userTypeMatches: true,
            hasPermission: false,
            hasOwnershipPermission: false,
        );

        // Assert
        $this->assertFalse($result);
    }

    public function testDestroy_noPermission_noOwnership_hasOwnershipPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'destroy',
            userIdMatches: false,
            userTypeMatches: false,
            hasPermission: false,
            hasOwnershipPermission: true,
        );

        // Assert
        $this->assertFalse($result);
    }

    public function testDestroy_noPermission_noOwnership_noOwnershipPermission()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'destroy',
            userIdMatches: false,
            userTypeMatches: false,
            hasPermission: false,
            hasOwnershipPermission: false,
        );

        // Assert
        $this->assertFalse($result);
    }

    public function testDestroy_noPermission_hasOwnershipPermission_userTypeNotMatching()
    {
        // Arrange and Act
        $result = $this->testUpdateOrDestroy(
            'destroy',
            userIdMatches: true,
            userTypeMatches: false,
            hasPermission: false,
            hasOwnershipPermission: true,
        );

        // Assert
        $this->assertFalse($result);
    }

    /*
     * Protected Methods
     */
    protected function testUpdateOrDestroy_noUser(string $permission)
    {
        // Arrange
        $policy = new CommentPolicy(null, $this->ownedComment);
        $policy = Mockery::mock($policy)
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();

        // Act
        $policy->shouldReceive($permission)
            ->once()
            ->passthru();

        $policy->shouldReceive('hasPermissionOrOwnership')
            ->with($permission)
            ->once()
            ->passthru();

        $policy->shouldNotReceive('userOwnsComment');

        $result = $policy->{$permission}();

        // Assert
        $this->assertFalse($result);
    }

    protected function testUpdateOrDestroy(
        string $permission,
        bool $userIdMatches,
        bool $userTypeMatches,
        bool $hasPermission,
        bool $hasOwnershipPermission
    ) {
        // Arrange
        $ownsComment = $userIdMatches && $userTypeMatches;
        $comment = $ownsComment ? $this->ownedComment : $this->unownedComment;

        if ($userIdMatches && !$userTypeMatches) {
            $comment = $this->wrongUserTypeComment; // Use an comment owned by a user of the same id but a different type, not the User model.
        }

        $policy = Mockery::mock(CommentPolicy::class, [$this->user, $comment])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();

        // Act
        $policy
            ->shouldReceive($permission)
            ->once()
            ->passthru();

        $policy
            ->shouldReceive('hasPermissionOrOwnership')
            ->with($permission)
            ->once()
            ->passthru();

        $this->user
            ->shouldReceive('hasPermissionTo')
            ->with('comment.' . $permission)
            ->once()
            ->andReturn($hasPermission);

        if ($hasPermission) {
            $policy->shouldNotReceive('userOwnsComment');
            $this->user->shouldNotReceive('getMorphClass');
        } else {
            $policy
                ->shouldReceive('userOwnsComment')
                ->once()
                ->passthru();

            if ($userTypeMatches) {
                $this->user
                    ->shouldReceive('getMorphClass')
                    ->twice()
                    ->andReturn('laravel-user');
            } else {
                $this->user
                    ->shouldReceive('getMorphClass')
                    ->andReturn('laravel-user');
                $this->userWrongType
                    ->shouldReceive('getMorphClass')
                    ->andReturn('laravel-user-unknown-type');
            }

            if ($ownsComment) {
                $this->user
                    ->shouldReceive('hasPermissionTo')
                    ->with("comment.{$permission}-owned")
                    ->once()
                    ->andReturn($hasOwnershipPermission);
            }
        }

        $result = $policy->{$permission}();

        return $result;
    }
}
