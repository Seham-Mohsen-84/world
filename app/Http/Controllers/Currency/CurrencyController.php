<?php

namespace App\Http\Controllers\Currency;

use App\Http\Controllers\BaseController;

class CurrencyController extends BaseController
{
    protected string $requestBasePath = 'App\\Http\\Requests\\Currency';

    protected string $actionBasePath = 'App\\World\\Actions\\Currency';
}
