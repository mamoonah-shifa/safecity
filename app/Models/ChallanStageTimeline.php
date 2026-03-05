<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Role
 * 
 * @property string $id
 * @property string $stage
 * @property string $timeline
 * @property string|null $fine_amount
 * @property string|null $consequences
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class  ChallanStageTimeline extends Model
{
	protected $table = 'challan_stage_timeline';
	public $timestamps = true;
    
    protected $fillable = [
        'stage',
        'timeline',
        'fine_amount',
        'consequences',
    ];
	
}
