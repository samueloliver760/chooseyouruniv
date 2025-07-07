<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScoreReqScholarship extends Model
{
    protected $table = 'table_score_req_scholarship';
    protected $primaryKey = 'score_req_scholarship_id';

    public $incrementing = true;

    protected $fillable = [
        'score_req_scholarship_id',
        'univ_scholarship_id',
        'indo_grade10_1',
        'indo_grade10_2',
        'indo_grade11_1',
        'indo_grade11_2',
        'eng_grade10_1',
        'eng_grade10_2',
        'eng_grade11_1',
        'eng_grade11_2',
        'math_grade10_1',
        'math_grade10_2',
        'math_grade11_1',
        'math_grade11_2',
        'avg_grade10_1',
        'avg_grade10_2',
        'avg_grade11_1',
        'avg_grade11_2',
        'created_at',
        'updated_at'
    ];

    public function univscholarship() {
        return $this->belongsTo(\App\Models\UnivScholarship::class, 'univ_scholarship_id', 'univ_scholarship_id');
    }
}
