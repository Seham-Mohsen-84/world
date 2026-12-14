<?php

namespace App\Http\Requests\Language;

use App\Http\Requests\BaseRequest;

class IndexRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'fields' => 'sometimes',
            'filters' => 'sometimes',
            'search' => 'sometimes',
        ];
    }
}
