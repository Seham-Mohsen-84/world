<?php

namespace App\Models;

use App\Models\Traits\WorldConnection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Language
 *
 * @property string $code
 * @property string $name
 * @property string $name_native
 * @property string $dir
 */
class Language extends Model
{
    use WorldConnection;

    protected $fillable = [
        'code',
        'name',
        'name_native',
        'dir',
    ];

    public $timestamps = false;

    /**
     * Get the table associated with the model.
     */
    public function getTable(): string
    {
        return config('world.migrations.languages.table_name', parent::getTable());
    }
}
