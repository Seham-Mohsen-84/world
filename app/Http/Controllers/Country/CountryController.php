<?php

namespace App\Http\Controllers\Country;

use App\Http\Controllers\BaseController;

class CountryController extends BaseController
{
    protected string $requestBasePath = 'App\\Http\\Requests\\Country';

    protected string $actionBasePath = 'App\\World\\Actions\\Country';
}
