<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RptAllUserSummaryDaily
 *
 * @package namespace App\Models;
 */
class RptAllUserSummaryDaily extends Model
{
    protected $table = 'rpt_all_user_daily_summaries';
    public $timestamps = false;

    protected $fillable = [
        'date',
        'year',
        'month',
        'day',
        'hour',
        'total_violation_count',
        'total_ack_count',
        'total_action_count',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        for ($i = 1; $i <= 50; $i++) {
            $this->fillable[] = "vt_count_$i";
            $this->fillable[] = "vt_ack_count_$i";
            $this->fillable[] = "vt_ac_$i";
        }

        // Optional: timestamps if you want to fill manually
        $this->fillable[] = 'created_at';
        $this->fillable[] = 'updated_at';
    }
}
