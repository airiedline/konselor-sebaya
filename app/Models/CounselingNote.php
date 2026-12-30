<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounselingNote extends Model
{
    protected $fillable = ['report_id', 'session_id', 'ai_record_id', 'counselor_id', 'content', 'visible_to_student'];
    protected $casts = ['visible_to_student' => 'boolean'];
    public function counselor() { return $this->belongsTo(User::class, 'counselor_id'); }
}