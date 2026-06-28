<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefDisaster extends Model
{
    protected $table = 'ref_disaster';
    protected $primaryKey = 'disaster_subtype';
    public $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'disaster_subtype', 'disaster_type', 'disaster_subgroup', 'disaster_group',
    ];

    public function events()
    {
        return $this->hasMany(FactEvent::class, 'disaster_subtype', 'disaster_subtype');
    }
}
