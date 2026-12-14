<?php

namespace App\Http\Controllers\Geolocate;

use App\Http\Controllers\BaseController;

class GeolocateController extends BaseController
{
    protected string $requestBasePath = 'App\\Http\\Requests\\Geolocate';

    protected string $actionBasePath = 'App\\World\\Actions\\Geolocate';
}
