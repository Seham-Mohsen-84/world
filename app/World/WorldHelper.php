<?php

namespace App\World;

use Exception;

/**
 * @method static \App\World\Actions\BaseAction countries(array $args = [])
 * @method static \App\World\Actions\BaseAction states(array $args = [])
 * @method static \App\World\Actions\BaseAction cities(array $args = [])
 * @method static \App\World\Actions\BaseAction timezones(array $args = [])
 * @method static \App\World\Actions\BaseAction currencies(array $args = [])
 * @method static \App\World\Actions\BaseAction languages(array $args = [])
 * @method static \App\World\Actions\BaseAction geolocate(array $args = [])
 */
class WorldHelper
{
    private ?bool $cacheOverride = null;

    private array $availableActions = [
        'countries' => [
            'actionBasePath' => 'App\\World\\Actions\\Country',
            'action' => 'index',
        ],
        'states' => [
            'actionBasePath' => 'App\\World\\Actions\\State',
            'action' => 'index',
        ],
        'cities' => [
            'actionBasePath' => 'App\\World\\Actions\\City',
            'action' => 'index',
        ],
        'timezones' => [
            'actionBasePath' => 'App\\World\\Actions\\Timezone',
            'action' => 'index',
        ],
        'currencies' => [
            'actionBasePath' => 'App\\World\\Actions\\Currency',
            'action' => 'index',
        ],
        'languages' => [
            'actionBasePath' => 'App\\World\\Actions\\Language',
            'action' => 'index',
        ],
        'geolocate' => [
            'actionBasePath' => 'App\\World\\Actions\\Geolocate',
            'action' => 'index',
        ],
    ];

    /**
     * @return mixed
     *
     * @throws Exception
     */
    public function __call($function, array $args = [])
    {
        [$actionBasePath, $action] = $this->fetchAction($function);

        $isCacheEnabled = $this->cacheOverride ?? config('world.cache.enabled', true);
        $this->cacheOverride = null;

        return app($this->formActionClass($actionBasePath, $action))->execute(! empty($args) ? $args[0] : [], $isCacheEnabled);
    }

    /**
     * @throws Exception
     */
    private function fetchAction(string $function): array
    {
        if (! in_array(strtolower($function), array_keys($this->availableActions))) {
            throw new Exception('Method not found!');
        }

        ['actionBasePath' => $actionBasePath, 'action' => $action] = $this->availableActions[strtolower($function)];

        return [$actionBasePath, $action];
    }

    private function formActionClass(string $actionBasePath, string $function): string
    {
        return implode('\\', [$actionBasePath, ucfirst($function)]).'Action';
    }

    /**
     * @return $this
     */
    public function setLocale(string $requestLocale): self
    {
        $setLocale = in_array($requestLocale, config('world.accepted_locales'), true)
            ? $requestLocale
            : config('app.fallback_locale');

        app()->setLocale($setLocale);

        return $this;
    }

    /**
     * Enable caching for the next action call.
     */
    public function withCaching(): self
    {
        $this->cacheOverride = true;

        return $this;
    }

    /**
     * Disable caching for the next action call.
     */
    public function withoutCaching(): self
    {
        $this->cacheOverride = false;

        return $this;
    }
}
