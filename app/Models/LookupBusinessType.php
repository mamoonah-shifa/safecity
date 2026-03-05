<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LookupBusinessType
 * 
 * @property int $id
 * @property string $name
 *
 * @package App\Models
 */
class LookupBusinessType extends Model
{
	protected $table = 'lookup_business_types';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];
}
