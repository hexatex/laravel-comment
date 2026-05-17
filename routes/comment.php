<?php

use Illuminate\Support\Facades\Route;
use Hexatex\LaravelComment\Http\Controllers\Admin;
use Hexatex\LaravelComment\Http\Controllers\Web;

Route::bindCommentModel();

// Admin Routes
Route::middleware('can:admin-features.access')->group(function () {

    // Api
    Route::prefix('admin/api')->middleware('api')->group(function () {
        Route::post('comment/index', [Admin\Api\CommentController::class, 'index'])->middleware('can:comment.index')->name('admin.comment.index');
        Route::get('comment/{comment}', [Admin\Api\CommentController::class, 'get'])->middleware('can:view,comment')->name('admin.comment.get');
        Route::put('comment/{comment}', [Admin\Api\CommentController::class, 'update'])->middleware('can:update,comment')->name('admin.comment.update');
        Route::delete('comment/{comment}', [Admin\Api\CommentController::class, 'destroy'])->middleware('can:destroy,comment')->name('admin.comment.destroy');
    });

    // Web
    Route::prefix('admin')->middleware('web')->group(function () {
        Route::get('comment', [Admin\CommentController::class, 'index'])->middleware('can:comment.index')->name('admin.web.comment.index');
        Route::get('comment/{comment}', [Admin\CommentController::class, 'show'])->middleware('can:view,comment')->name('admin.web.comment.show');
    });
});

// Public Api Routes
Route::prefix('api')->middleware('api')->group(function () {
    Route::post('comment/index', [Web\Api\CommentController::class, 'index'])->middleware('can:comment.index')->name('comment.index'); // todo needs a test and needs a commentable parameter, either route binding or IndexRequest field
    Route::get('comment/{comment}', [Web\Api\CommentController::class, 'get'])->middleware('can:view,comment')->name('comment.get');
    Route::post('comment', [Web\Api\CommentController::class, 'store'])->name('comment.store');
    Route::put('comment/{comment}', [Web\Api\CommentController::class, 'update'])->middleware('can:update,comment')->name('comment.update');
    Route::delete('comment/{comment}', [Web\Api\CommentController::class, 'destroy'])->middleware('can:destroy,comment')->name('comment.destroy');
});

// Public Web Routes
Route::middleware('web')->group(function () {
    Route::get('comment', [Web\CommentController::class, 'index'])->middleware('can:comment.index')->name('web.comment.index');
    Route::get('comment/{comment}', [Web\CommentController::class, 'show'])->middleware('can:view,comment')->name('web.comment.show');
});
