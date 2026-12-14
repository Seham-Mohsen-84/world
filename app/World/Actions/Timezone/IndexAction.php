<?php

namespace App\World\Actions\Timezone;

use App\World\Actions\ActionInterface;
use App\World\Actions\BaseAction;
use App\World\Actions\Timezone\Queries\IndexQuery;
use App\World\Actions\Timezone\Transformers\IndexTransformer;
use App\World\Data\WorldDataCache;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class IndexAction extends BaseAction implements ActionInterface
{
    use IndexTransformer;

    protected string $cacheTag = 'timezones';

    protected string $attribute = 'timezone';

    protected array $defaultFields = [
        'id',
        'name',
    ];

    protected array $availableFields = [
        'id',
        'name',
        'country_id',
    ];

    protected array $availableRelations = [
        'country',
    ];

    /**
     * @return $this
     */
    public function execute(array $args = [], bool $isCacheEnabled = true): self
    {
        [
            'fields' => $fields,
            'filters' => $filters,
            'search' => $search,
        ] = $args + [
            'fields' => null,
            'filters' => null,
            'search' => null,
        ];

        $this->validateArguments($fields, $filters);

        // cache
        $this->data = ($search === null && $isCacheEnabled)
            ? collect(Cache::remember(
                WorldDataCache::prefix().$this->cacheKey,
                config('world.cache.ttl', 86400),
                fn () => $this->indexQuery($search)->toArray()
            ))
            : $this->indexQuery($search);

        $this->success = ! empty($this->data);

        return $this;
    }

    private function indexQuery(?string $search = null): Collection
    {
        return $this->transform(
            (new IndexQuery($this->validatedFilters, $this->validatedRelations, $search))(),
            array_merge($this->validatedFields, $this->validatedRelations)
        );
    }
}
