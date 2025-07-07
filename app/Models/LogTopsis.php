<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogTopsis extends Model
{
    protected $table = 'table_log_topsis';
    protected $primaryKey = 'topsis_id';
    
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
            'topsis_id',
            'session_id',
            'student_id',
            'university_id',
            'reputation_rating',
            'facilities_rating',
            'location_rating',
            'accredication_rating',
            'reputation_nk',
            'facilities_nk',
            'location_nk',
            'accredication_nk',
            'reputation_na',
            'facilities_na',
            'location_na',
            'accredication_na',
            'reputation_mktb',
            'facilities_mktb',
            'location_mktb',
            'accredication_mktb',
            'reputation_pos',
            'facilities_pos',
            'location_pos',
            'accredication_pos',
            'reputation_neg',
            'facilities_neg',
            'location_neg',
            'accredication_neg',
            'solusi_positif',
            'solusi_negatif',
            'distance',
    ];

    public function university() {
        return $this->belongsTo(\App\Models\University::class, 'university_id', 'university_id');
    }

     public function student() {
        return $this->belongsTo(\App\Models\Student::class, 'student_id', 'student_id');
    }   
}
