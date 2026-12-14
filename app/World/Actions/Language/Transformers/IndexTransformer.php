<?php

namespace App\World\Actions\Language\Transformers;

use Illuminate\Database\Eloquent\Collection;

trait IndexTransformer
{
    protected function transform(Collection $languages, array $fields): \Illuminate\Support\Collection
    {
        return $languages->map(fn ($language) => $language->only($fields));
    }
}
