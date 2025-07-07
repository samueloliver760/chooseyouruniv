<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    protected $table = 'table_major';
    protected $primaryKey = 'major_id';

    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'major_id',
        'major_name',
        'major_field',
        'major_is_active',
        'created_at',
        'updated_at'
    ];
}
