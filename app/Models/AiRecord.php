<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiRecord extends Model
{
    protected $fillable = [
    'report_id', 'version', 'summary', 'chronology', 'key_points', 'student_efforts',
    'impact_summary', 'needs_expressed', 'unconfirmed_info', 'raw_response', 'status',
    'reviewed_by', 'reviewed_at', 'error_message',
];

protected $casts = [
    'chronology' => 'array',
    'key_points' => 'array',
    'student_efforts' => 'array',
    'unconfirmed_info' => 'array',
    'raw_response' => 'array',
    'reviewed_at' => 'datetime',
];

    public function report()   { return $this->belongsTo(Report::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
}