<?php

namespace App\Http\Requests\Backend\V01\Auth;

use Illuminate\Foundation\Http\FormRequest;

class OwnerLoginRequest extends FormRequest
{
    public function rules(): array
    {
	    return [
		    'phone_number' => 'required|exists:owner_users',
	    ];
    }
}
