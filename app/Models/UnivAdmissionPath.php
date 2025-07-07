<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnivAdmissionPath extends Model
{
    protected $table = 'table_univ_admisson_path';
    protected $primaryKey = 'univap_id';

    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'univap_id',
        'univap_name',
        'admission_path_id',
        'university_id',
        'univap_desc',
        'admission_path_link',
        'start_date',
        'end_date',
        'test_date',
        'annoucement_date',
        'univap_is_active',
        'created_at',
        'updated_at'
    ];

    public function university() {
        return $this->belongsTo(\App\Models\University::class, 'university_id', 'university_id');
    }

    public function admissionpath() {
        return $this->belongsTo(\App\Models\AdmissionPath::class, 'admission_path_id', 'admission_path_id');
    }
}
