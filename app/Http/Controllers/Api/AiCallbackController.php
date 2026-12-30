<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AiRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AiCallbackController extends Controller
{
    public function __invoke(Request $request)
    {
        $secret = (string) config('services.n8n.secret');
        if ($secret === '' || !hash_equals($secret, (string) $request->header('X-Webhook-Secret', ''))) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $v = Validator::make($request->all(), [
            'ai_record_id' => 'required|integer|exists:ai_records,id',
            'status' => 'required|in:success,error',
            'message' => 'nullable|string|max:255',
            'data' => 'required_if:status,success|array',
            'data.summary' => 'required_if:status,success|string|max:1500',
            'data.key_points' => 'nullable|array|max:10',
            'data.key_points.*' => 'string|max:500',
            'data.student_efforts' => 'nullable|array|max:10',
            'data.student_efforts.*' => 'string|max:500',
            'data.unconfirmed_info' => 'nullable|array|max:10',
            'data.unconfirmed_info.*' => 'string|max:500',
        ]);

        if ($v->fails()) {
            return response()->json(['message' => 'Payload tidak valid', 'errors' => $v->errors()], 422);
        }

        $record = AiRecord::findOrFail($request->integer('ai_record_id'));

        if (!in_array($record->status, ['pending', 'failed'], true)) {
            return response()->json(['message' => 'Record sudah diproses'], 409);
        }

        if ($request->input('status') === 'error') {
            $record->update([
                'status' => 'failed',
                'error_message' => mb_substr($request->input('message', 'Pemrosesan AI gagal'), 0, 255),
            ]);
            return response()->json(['message' => 'ok']);
        }

        $d = $request->input('data');
        $record->update([
            'summary' => mb_substr(trim($d['summary']), 0, 1500),
            'key_points' => array_values($d['key_points'] ?? []),
            'student_efforts' => array_values($d['student_efforts'] ?? []),
            'unconfirmed_info' => array_values($d['unconfirmed_info'] ?? []),
            'chronology' => null,
            'impact_summary' => null,
            'needs_expressed' => null,
            'raw_response' => $d,
            'status' => 'draft',
            'error_message' => null,
        ]);

        ActivityLog::create([
            'action' => 'ai.draft_received', 'entity_type' => 'ai_record',
            'entity_id' => $record->id, 'ip_address' => $request->ip(),
        ]);

        return response()->json(['message' => 'ok']);
    }
}