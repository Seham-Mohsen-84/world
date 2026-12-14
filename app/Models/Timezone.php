<?php

namespace App\Models;

use App\Models\Traits\TimezoneRelations;
use App\Models\Traits\WorldConnection;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $country_id
 * @property string $name
 * @property-read Model|Country|null $country
 */
class Timezone extends Model
{
    use TimezoneRelations;
    use WorldConnection;

    protected $fillable = [
        'country_id',
        'name',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'country_id' => 'int',
        ];
    }

    /**
     * Get the table associated with the model.
     */
    public function getTable(): string
    {
        return config('world.migrations.timezones.table_name', parent::getTable());
    }
}
