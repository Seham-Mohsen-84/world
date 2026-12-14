<?php

namespace App\Http\Middleware;

use App\World\Geolocate\GeolocateService;
use Closure;
use Illuminate\Http\Request;

class Geolocate
{
    protected GeolocateService $geolocateService;

    public function __construct(GeolocateService $geolocateService)
    {
        $this->geolocateService = $geolocateService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // Extract and store the client IP for later use
        $ip = $this->geolocateService->getClientIp();
        $this->geolocateService->setClientIp($ip);

        return $next($request);
    }
}
