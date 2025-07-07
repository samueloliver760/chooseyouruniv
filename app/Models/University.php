<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    protected $table = 'table_university';
    protected $primaryKey = 'university_id';

    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'university_id',
        'unviersity_logo',
        'university_ppdikti_code',
        'university_name',
        'university_accreditation',
        'university_major_number',
        'university_type',
        'university_phone',
        'university_website',
        'province_id',
        'city_id',
        'university_coordinate',
        'university_address',
        'is_available_scholarship',
        'dorm_avillable',
        'university_ranking',
        'facilities',
        'created_at',
        'updated_at',

    ];

    public function province() {
        return $this->belongsTo(\App\Models\Province::class, 'province_id', 'province_id');
    }
    public function city() {
        return $this->belongsTo(\App\Models\City::class, 'city_id', 'city_id');
    }
}
