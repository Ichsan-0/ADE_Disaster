<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefLocation extends Model
{
    protected $table = 'ref_location';
    protected $primaryKey = 'iso';
    public $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'iso', 'country', 'region', 'subregion',
    ];

    public function events()
    {
        return $this->hasMany(FactEvent::class, 'iso', 'iso');
    }
}
