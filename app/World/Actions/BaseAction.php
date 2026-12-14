<?php

namespace App\World\Actions;

use App\Http\Response\ResponseBuilder;
use App\World\Actions\Traits\IndexFieldsTrait;
use Illuminate\Support\Collection;

class BaseAction
{
    use IndexFieldsTrait;

    public bool $success = true;

    public Collection $data;

    protected string $cacheTag;

    protected string $cacheKey;

    protected string $attribute;

    public function withResponse(): ResponseBuilder
    {
        return ResponseBuilder::make()
            ->setSuccess($this->success)
            ->setAttributeMessage($this->attribute, true)
            ->setData($this->data)
            ->setStatusCode(
                $this->success
                    ? ResponseBuilder::HTTP_OK
                    : ResponseBuilder::HTTP_NOT_FOUND
            );
    }
}
