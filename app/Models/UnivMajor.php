<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnivMajor extends Model
{
    protected $table = 'table_univ_major';
    protected $primaryKey = 'univ_major_id';

    public $incrementing = true;

    protected $fillable = [
        'univ_major_id',
        'university_id',
        'major_id',
        'univ_major_accreditation',
        'snbp_capacity',
        'snbt_capacity',
        'mandiri_capacity',
        'required_portofolio',
        'univ_major_active',
        'created_at',
        'updated_at'
    ];

    public function university() {
        return $this->belongsTo(\App\Models\University::class, 'university_id', 'university_id');
    }

    public function major() {
        return $this->belongsTo(\App\Models\Major   ::class, 'major_id', 'major_id');
    }
}
