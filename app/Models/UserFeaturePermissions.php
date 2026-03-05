<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFeaturePermissions extends Model
{
    protected $table = 'user_feature_permissions';
    public $timestamps = false;

    protected $casts = [
        'user_id' => 'integer',
        'feature_id' => 'integer',
        'operation_ids' => 'array',
    ];

    protected $fillable = [
        'user_id',
        'feature_id',
        'operation_ids',
    ];
    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
