<?php

namespace App\World\Actions\Country;

use App\World\Actions\ActionInterface;
use App\World\Actions\BaseAction;
use App\World\Actions\Country\Queries\IndexQuery;
use App\World\Actions\Country\Transformers\IndexTransformer;
use App\World\Data\WorldDataCache;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class IndexAction extends BaseAction implements ActionInterface
{
    use IndexTransformer;

    protected string $module = 'countries';

    protected string $cacheTag = 'countries';

    protected string $attribute = 'country';

    protected array $defaultFields = [
        'id',
        'name',
    ];

    protected array $computedFields = ['flag'];

    protected array $availableFields = [
        'id',
        'iso2',
        'iso3',
        'name',
        'phone_code',
        'region',
        'subregion',
    ];

    protected array $availableRelations = [
        'states',
        'cities',
        'timezones',
        'currency',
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
