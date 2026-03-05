<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LookupStoreTimezone
 * 
 * @property int $id
 * @property string $utc
 * @property string $name
 *
 * @package App\Models
 */
class LookupStoreTimezone extends Model
{
	protected $table = 'lookup_store_timezones';
	public $timestamps = false;

	protected $fillable = [
		'utc',
		'name'
	];
}
