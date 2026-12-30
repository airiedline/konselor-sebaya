<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'public_ref', 'student_id', 'category_id', 'title', 'story', 'started_when',
        'impact', 'help_needed', 'is_urgent', 'status', 'assigned_counselor_id',
    ];

    protected $casts = [
        'story' => 'encrypted',
        'impact' => 'encrypted',
        'is_urgent' => 'boolean',
    ];

    public const STATUS_LABELS = [
    'submitted' => 'Dikirim',
    'in_review' => 'Diperiksa',
    'in_progress' => 'Sedang ditangani',
    'completed' => 'Sudah ditangani',
    'closed' => 'Ditutup',
    ];

    public function student()   { return $this->belongsTo(User::class, 'student_id'); }
    public function counselor() { return $this->belongsTo(User::class, 'assigned_counselor_id'); }
    public function category()  { return $this->belongsTo(ReportCategory::class, 'category_id'); }
    public function aiRecords() { return $this->hasMany(AiRecord::class); }
    public function latestAi()  { return $this->hasOne(AiRecord::class)->latestOfMany('version'); }
    public function notes()     { return $this->hasMany(CounselingNote::class); }
    public function schedules() { return $this->hasMany(Schedule::class); }
    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}