<?php

namespace App\World\Actions;

interface ActionInterface
{
    public function execute(array $args): self;
}
