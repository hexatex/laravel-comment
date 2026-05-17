<?php

namespace Hexatex\LaravelComment\Comment\Resources\Admin;

use Hexatex\LaravelComment\AdminCommentableResources;
use Hexatex\LaravelImage\Image\Resources\Admin\ImageResource;
use Hexatex\LaravelMisc\AdminAuthenticatableResources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'morph_class' => $this->getMorphClass(),
            'content' => $this->content,
            'author_name' => $this->author_name,
            'author_email' => $this->author_email,
            'author_ip' => $this->author_ip,
            'author_user_agent' => $this->author_user_agent,
            'approved' => $this->approved,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            /* Relationships */
            'commentable' => AdminCommentableResources::single($this->whenLoaded('commentable')),
            'author' => AdminAuthenticatableResources::single($this->whenLoaded('author')),
        ];
    }
}
