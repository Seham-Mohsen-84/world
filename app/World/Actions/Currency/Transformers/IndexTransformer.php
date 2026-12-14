<?php

namespace App\World\Actions\Currency\Transformers;

use Illuminate\Database\Eloquent\Collection;

trait IndexTransformer
{
    protected function transform(Collection $currencies, array $fields): \Illuminate\Support\Collection
    {
        return $currencies
            ->map(
                function ($currency) use ($fields) {
                    $return = $currency->only($fields);

                    if (in_array('country', $fields)) {
                        $return = array_merge(
                            $return,
                            ['country' => $currency->country->only('id', 'name')]
                        );
                    }

                    return $return;
                }
            );
    }
}
