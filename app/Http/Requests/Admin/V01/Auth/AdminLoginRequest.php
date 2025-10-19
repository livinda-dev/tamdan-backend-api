<?php

namespace App\Http\Requests\Admin\V01\Auth;

use Illuminate\Foundation\Http\FormRequest;

class AdminLoginRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
	    return [
		    'email' => 'required|email|max:255',
		    'password' => 'required',
	    ];
    }
}
