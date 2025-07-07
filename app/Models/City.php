<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $table = 'table_city';
    protected $primaryKey = 'city_id';

    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'city_id',
        'city_name',
        'province_id',
        'city_is_active',
        'created_at',
        'updated_at',
    ];

    public function province() {
        return $this->belongsTo(\App\Models\Province::class, 'province_id', 'province_id');
    }
}
