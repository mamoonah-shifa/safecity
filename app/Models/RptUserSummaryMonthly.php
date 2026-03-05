<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RptAllUserSummaryDaily
 *
 * @package namespace App\Models;
 */
class RptUserSummaryMonthly extends Model
{
    protected $table = 'rpt_user_monthly_summaries';
    public $timestamps = false;

    protected $fillable = [
        'date',
        'year',
        'month',
        'day',
        'hour',
        'user_id',
        'user_name',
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

        $this->fillable[] = 'created_at';
        $this->fillable[] = 'updated_at';
    }
}
