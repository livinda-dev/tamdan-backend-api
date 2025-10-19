<?php

namespace App\Http\Requests\Backend\V01\Auth;

use App\Exceptions\BusinessException;
use App\Helpers\CoreBase;
use App\Service\MediaService;
use Illuminate\Foundation\Http\FormRequest;

class CheckAuthRequest extends FormRequest
{
    public function rules(): array
    {
	    return [
		    'access_token' => 'required',
	    ];
    }

    public function getAccessToken(): string
    {
        return request()->access_token;
    }
}
