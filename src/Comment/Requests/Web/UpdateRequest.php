<?php

namespace Hexatex\LaravelComment\Comment\Requests\Web;

use Hexatex\LaravelComment\CommentableModels;
use Hexatex\LaravelMisc\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;
use \Auth;

class UpdateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'content' => ['required', 'string', 'max:1000'],
        ];
    }
}
