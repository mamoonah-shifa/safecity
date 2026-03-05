<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string     $code_alpha2
 * @property string     $name
 * @property int        $code_num
 * @property string     $status
 * @property int        $deleted_at
 * @property int        $created_at
 * @property int        $updated_at
 */

class LookupCountry extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'lookup_countries';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = [
        'code_alpha2',
        'name',
        'code_num',
		'status'
	];
}
