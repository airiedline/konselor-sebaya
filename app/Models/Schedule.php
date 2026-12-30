<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['counselor_id', 'student_id', 'report_id', 'start_time', 'end_time', 'status', 'student_note'];
    protected $casts = ['start_time' => 'datetime', 'end_time' => 'datetime'];

    public function counselor() { return $this->belongsTo(User::class, 'counselor_id'); }
    public function student()   { return $this->belongsTo(User::class, 'student_id'); }
    public function report()    { return $this->belongsTo(Report::class); }
}