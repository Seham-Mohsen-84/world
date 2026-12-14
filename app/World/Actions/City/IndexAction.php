<?php

namespace App\World\Actions\City;

use App\World\Actions\ActionInterface;
use App\World\Actions\BaseAction;
use App\World\Actions\City\Queries\IndexQuery;
use App\World\Actions\City\Transformers\IndexTransformer;
use App\World\Data\WorldDataCache;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class IndexAction extends BaseAction implements ActionInterface
{
    use IndexTransformer;

    protected string $module = 'cities';

    protected string $cacheTag = 'cities';

    protected string $attribute = 'city';

    protected array $defaultFields = [
        'id',
        'name',
    ];

    protected array $availableFields = [
        'id',
        'name',
        'state_id',
        'country_id',
        'country_code',
    ];

    protected array $availableRelations = [
        'country',
        'state',
    ];

    /**
     * @return $this
     */
    public function execute(array $args, bool $isCacheEnabled = true): self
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
