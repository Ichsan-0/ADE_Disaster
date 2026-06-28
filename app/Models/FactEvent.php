<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactEvent extends Model
{
    protected $table = 'fact_event';
    protected $primaryKey = 'dis_no';
    public $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'dis_no', 'iso', 'disaster_subtype',
        'start_year', 'total_deaths', 'total_affected', 'total_damage_usd',
    ];

    public function location()
    {
        return $this->belongsTo(RefLocation::class, 'iso', 'iso');
    }

    public function disaster()
    {
        return $this->belongsTo(RefDisaster::class, 'disaster_subtype', 'disaster_subtype');
    }
}
