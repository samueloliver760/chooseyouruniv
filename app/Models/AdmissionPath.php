<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionPath extends Model
{
    protected $table = 'table_admission_path';
    protected $primaryKey = 'admission_path_id';

    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'admission_path_id',
        'admission_path_type',
        'university_type',
        'admission_path_desc',
        'start_date',
        'end_date',
        'annocument_date',
        'admission_path_is_active',
        'created_at',
        'updated_at',
    ];
}
