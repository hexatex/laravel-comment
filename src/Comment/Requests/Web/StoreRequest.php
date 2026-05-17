<?php

namespace Hexatex\LaravelComment\Comment\Requests\Web;

use Hexatex\LaravelComment\CommentableModels;
use Hexatex\LaravelMisc\FormRequest;
use Hexatex\LaravelValidation\Rules\MorphIdExists;
use Hexatex\LaravelValidation\Rules\MorphTypeAllowed;
use Illuminate\Validation\Rules\RequiredIf;
use \Auth;

class StoreRequest extends FormRequest
{
    public function rules()
    {
        return [
            'content' => ['required', 'string', 'max:1000'],
            'author_name' => ['nullable', 'string', 'max:191', new RequiredIf(!Auth::check())],
            'author_email' => ['nullable', 'string', 'max:191', new RequiredIf(!Auth::check())],
            'commentable.morph_class' => ['required', new MorphTypeAllowed(CommentableModels::class)],
            'commentable.id' => ['required', new MorphIdExists(CommentableModels::class)],
        ];
    }
}
