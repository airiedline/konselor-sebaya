<?php

namespace App\Jobs;

use App\Models\AiRecord;
use App\Services\OpenRouterService;
use Illuminate\Foundation\Bus\Dispatchable;

/**
 * Nama class sengaja tidak diubah supaya controller lama tidak perlu diedit.
 * Sekarang job ini memanggil OpenRouter, bukan n8n.
 */
class SendReportToN8n
{
    use Dispatchable;

    public function __construct(public int $aiRecordId) {}

    public function handle(OpenRouterService $ai): void
    {
        $record = AiRecord::find($this->aiRecordId);
        if ($record && $record->status === 'pending') {
            $ai->summarize($record);
        }
    }
}