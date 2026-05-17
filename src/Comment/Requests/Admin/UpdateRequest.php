<?php

namespace Hexatex\LaravelComment\Comment\Requests\Admin;

use Hexatex\LaravelMisc\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;
use \Auth;

class UpdateRequest extends FormRequest
{
    public function rules()
    {
        if ($this->route('comment')->author) {
            return [
                'content' => ['required', 'string', 'max:1000'],
                'approved' => ['required', 'boolean'],
            ];
        }

        return [
            'content' => ['required', 'string', 'max:1000'],
            'author_name' => ['nullable', 'string', 'max:191', new RequiredIf(!Auth::check())],
            'author_email' => ['nullable', 'string', 'max:191', new RequiredIf(!Auth::check())],
            'approved' => ['required', 'boolean'],
        ];
    }
}
