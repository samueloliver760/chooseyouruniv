<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnivScholarship extends Model
{
    protected $table = 'table_univ_scholarship';
    public $primaryKey = 'univ_scholarship_id';

    public $incrementing = true;

    protected $fillable = [
    'univ_scholarship_id',
    'univ_scholarship_name',
    'university_id',
    'scholarship_id',
    'univ_scholarship_desc',
    'univ_scholarship_coverage',
    'info_link',
    'umiv_scholarship_is_active',
    'created_at',
    'updated_at',

    ];

    public function university() {
        return $this->belongsTo(\App\Models\University::class, 'university_id', 'university_id');
    }

    public function scholarship() {
        return $this->belongsTo(\App\Models\Scholarship::class, 'scholarship_id', 'scholarship_id');

    }
}
