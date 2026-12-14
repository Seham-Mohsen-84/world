<?php

namespace App\Http\Controllers;

use App\Http\Response\ResponseBuilder;
use Illuminate\Http\JsonResponse;

class BaseController
{
    protected string $requestBasePath = 'App\\Http\\Requests';

    protected string $actionBasePath = 'App\\World\\Actions';

    /**
     * @param  null  $args
     */
    public function __call($function, $args = null): JsonResponse
    {
        // Request class
        $requestClass = $this->composeRequestClass($function);

        $actionArgs = class_exists($requestClass) ? app($requestClass)->validated() : null;

        // Action
        $responseBuilder = app($this->composeActionClass($function))
            ->execute($actionArgs)
            ->withResponse();

        // Response
        return $this->respond($responseBuilder);
    }

    private function composeRequestClass(string $function): string
    {
        return implode('\\', [$this->requestBasePath, ucfirst($function)]).'Request';
    }

    private function composeActionClass(string $function): string
    {
        return implode('\\', [$this->actionBasePath, ucfirst($function)]).'Action';
    }

    public function respond(ResponseBuilder $responseBuilder): JsonResponse
    {
        return $responseBuilder->toJson();
    }
}
