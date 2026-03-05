<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class RptLocationSummeryMonthly.
 *
 * @package namespace App\Models;
 */
class RptLocationSummeryMonthly extends Model
{


    protected $table = 'rpt_location_monthly_summeries';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'year',
        'month',
        'location_id',
        'location_id_name',
        'last_violation_critical',
        'last_violation_minor',
        'vehicle_count',
        'vehicle_action_count',
        'violation_critical',
        'violation_minor',
        'vehicle_ack_count',
        'vehicle_missed_count',
        'vt_count_1',
        'vt_count_2',
        'vt_count_3',
        'vt_count_4',
        'vt_count_5',
        'vt_count_6',
        'vt_count_7',
        'vt_count_8',
        'vt_count_9',
        'vt_count_10',
        'vt_count_11',
        'vt_count_12',
        'vt_count_13',
        'vt_count_14',
        'vt_count_15',
        'vt_count_16',
        'vt_count_17',
        'vt_count_18',
        'vt_count_19',
        'vt_count_20',
        'vt_count_21',
        'vt_count_22',
        'vt_count_23',
        'vt_count_24',
        'vt_count_25',
        'vt_count_26',
        'vt_count_27',
        'vt_count_28',
        'vt_count_29',
        'vt_count_30',
        'vt_count_31',
        'vt_count_32',
        'vt_count_33',
        'vt_count_34',
        'vt_count_35',
        'vt_count_36',
        'vt_count_37',
        'vt_count_38',
        'vt_count_39',
        'vt_count_40',
        'vt_count_41',
        'vt_count_42',
        'vt_count_43',
        'vt_count_44',
        'vt_count_45',
        'vt_count_46',
        'vt_count_47',
        'vt_count_48',
        'vt_count_49',
        'vt_count_50',
        'vt_va_count_1',
        'vt_va_count_2',
        'vt_va_count_3',
        'vt_va_count_4',
        'vt_va_count_5',
        'vt_va_count_6',
        'vt_va_count_7',
        'vt_va_count_8',
        'vt_va_count_9',
        'vt_va_count_10',
        'vt_va_count_11',
        'vt_va_count_12',
        'vt_va_count_13',
        'vt_va_count_14',
        'vt_va_count_15',
        'vt_va_count_16',
        'vt_va_count_17',
        'vt_va_count_18',
        'vt_va_count_19',
        'vt_va_count_20',
        'vt_va_count_21',
        'vt_va_count_22',
        'vt_va_count_23',
        'vt_va_count_24',
        'vt_va_count_25',
        'vt_va_count_26',
        'vt_va_count_27',
        'vt_va_count_28',
        'vt_va_count_29',
        'vt_va_count_30',
        'vt_va_count_31',
        'vt_va_count_32',
        'vt_va_count_33',
        'vt_va_count_34',
        'vt_va_count_35',
        'vt_va_count_36',
        'vt_va_count_37',
        'vt_va_count_38',
        'vt_va_count_39',
        'vt_va_count_40',
        'vt_va_count_41',
        'vt_va_count_42',
        'vt_va_count_43',
        'vt_va_count_44',
        'vt_va_count_45',
        'vt_va_count_46',
        'vt_va_count_47',
        'vt_va_count_48',
        'vt_va_count_49',
        'vt_va_count_50'
    ];
}
