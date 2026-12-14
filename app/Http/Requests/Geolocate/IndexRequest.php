<?php

namespace App\Http\Requests\Geolocate;

use App\Http\Requests\BaseRequest;

class IndexRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'ip' => 'sometimes|ip',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'ip.ip' => 'The provided IP address is not valid.',
        ];
    }
}
