<?php

namespace App\Models\Traits;

trait WorldConnection
{
    /**
     * Get the connection associated with the model.
     */
    public function getConnectionName(): string
    {
        return config('world.connection');
    }
}
