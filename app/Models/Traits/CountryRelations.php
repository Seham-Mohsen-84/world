<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait CountryRelations
{
    public function states(): HasMany
    {
        $stateClass = config('world.models.states');

        return $this->hasMany($stateClass, 'country_id', 'id');
    }

    public function cities(): HasMany
    {
        $cityClass = config('world.models.cities');

        return $this->hasMany($cityClass, 'country_id', 'id');
    }

    public function timezones(): HasMany
    {
        $timezoneClass = config('world.models.timezones');

        return $this->hasMany($timezoneClass, 'country_id', 'id');
    }

    public function currency(): HasOne
    {
        $currencyClass = config('world.models.currencies');

        return $this->hasOne($currencyClass, 'country_id', 'id');
    }
}
