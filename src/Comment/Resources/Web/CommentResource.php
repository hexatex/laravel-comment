<?php

namespace Hexatex\LaravelComment\Comment\Resources\Web;

use Hexatex\LaravelComment\WebCommentableResources;
use Hexatex\LaravelImage\Image\Resources\Web\ImageResource;
use Hexatex\LaravelMisc\WebAuthenticatableResources;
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
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            /* Relationships */
            'commentable' => WebCommentableResources::single($this->whenLoaded('commentable')),
            'author' => WebAuthenticatableResources::single($this->whenLoaded('author')),
        ];
    }
}
