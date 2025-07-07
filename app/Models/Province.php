<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'table_province';
    protected $primaryKey = 'province_id';

    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'province_id',
        'province_name',
        'province_is_active',
        'created_at',
        'updated_at',
    ];

}
