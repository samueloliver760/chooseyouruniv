<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $table = 'table_scholarship';
    protected $primaryKey = 'scholarship_id';

    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'scholarship_id',
        'scholarship_type',
        'scholarship_type_desc',
        'scholarship_is_active',
        'created_at',
        'updated_at'
    ];

}
