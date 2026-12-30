<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;
    protected $fillable = ['user_id', 'action', 'entity_type', 'entity_id', 'detail', 'ip_address'];
    protected $casts = ['detail' => 'array'];

    public static function record(string $action, ?string $type = null, ?int $id = null, array $detail = []): void
    {
        static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity_type' => $type,
            'entity_id' => $id,
            'detail' => $detail ?: null,
            'ip_address' => request()->ip(),
        ]);
    }
}