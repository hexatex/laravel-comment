<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommentsTable extends Migration
{
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->comment('See Hexatex\LaravelComment\Comment\Contracts\Commentable and Hexatex\LaravelMisc\Contracts\Authenticatable');

            $table->ulid('id')->index();
            $table->text('content');
            $table->string('author_name')->nullable();
            $table->string('author_email')->nullable();
            $table->string('author_ip')->nullable();
            $table->string('author_user_agent')->nullable();
            $table->boolean('approved')->default(false)->index();

            $table->ulidMorphs('commentable');
            $table->nullableUlidMorphs('author');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('comments');
    }
}
