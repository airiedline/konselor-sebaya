<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounselingSession extends Model
{
    protected $fillable = ['report_id', 'counselor_id', 'student_id', 'session_date', 'mode', 'status'];
    protected $casts = ['session_date' => 'datetime'];
}