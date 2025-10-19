<?php

namespace App\Http\Requests\Backend\V01\Auth;

use App\Exceptions\BusinessException;
use App\Helpers\CoreBase;
use App\Service\MediaService;
use Illuminate\Foundation\Http\FormRequest;

class OwnerRegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required',
            'phone_number' => 'required|unique:owner_users,phone_number',
            'password' => 'required|string|min:8',
        ];
    }

    public function getPhoneNumber(): string
    {
        return CoreBase::formatPhoneNumber(request()->phone_number);
    }

    public function getName()
    {
        return request()->name;
    }

    public function getEmail()
    {
        return request()->email;
    }

    public function getGender(): string
    {
        return CoreBase::getGender(request()->gender);
    }

    public function getAddress()
    {
        return request()->address;
    }

    /**
     * @throws BusinessException
     */
    public function getImagePath($dir): ?string
    {
        return MediaService::uploadBase64(request()->image_path, $dir);
    }
}
