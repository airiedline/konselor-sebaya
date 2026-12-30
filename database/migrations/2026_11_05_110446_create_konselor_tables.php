<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('report_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('description', 255)->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        // Laporan asli. Tidak pernah ditimpa oleh AI.
        Schema::create('reports', function (Blueprint $t) {
            $t->id();
            $t->char('public_ref', 32)->unique();           // ID acak yang dikirim ke AI
            $t->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('category_id')->constrained('report_categories')->restrictOnDelete();
            $t->string('title', 200);
            $t->text('story');                               // terenkripsi (cast)
            $t->string('started_when', 150)->nullable();
            $t->text('impact')->nullable();                  // terenkripsi (cast)
            $t->string('help_needed', 255)->nullable();
            $t->boolean('is_urgent')->default(false);
            $t->enum('status', ['submitted', 'in_review', 'in_progress', 'completed', 'closed'])->default('submitted');
            $t->foreignId('assigned_counselor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index(['status', 'is_urgent']);
        });

        // Hasil AI, terpisah dari laporan.
        Schema::create('ai_records', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $t->unsignedInteger('version')->default(1);
            $t->text('summary')->nullable();
            $t->json('chronology')->nullable();
            $t->json('key_points')->nullable();
            $t->text('impact_summary')->nullable();
            $t->text('needs_expressed')->nullable();
            $t->json('unconfirmed_info')->nullable();
            $t->json('raw_response')->nullable();            // output asli AI, tidak diubah
            $t->enum('status', ['pending', 'draft', 'approved', 'rejected', 'failed'])->default('pending');
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('reviewed_at')->nullable();
            $t->string('error_message', 255)->nullable();
            $t->timestamps();
        });

        Schema::create('counseling_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $t->foreignId('counselor_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $t->dateTime('session_date');
            $t->enum('mode', ['online', 'offline'])->default('online');
            $t->enum('status', ['scheduled', 'done', 'cancelled'])->default('scheduled');
            $t->timestamps();
        });

        Schema::create('counseling_notes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $t->foreignId('session_id')->nullable()->constrained('counseling_sessions')->nullOnDelete();
            $t->foreignId('ai_record_id')->nullable()->constrained('ai_records')->nullOnDelete();
            $t->foreignId('counselor_id')->constrained('users')->restrictOnDelete();
            $t->text('content');
            $t->boolean('visible_to_student')->default(false);
            $t->timestamps();
        });

        Schema::create('schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('counselor_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('student_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('report_id')->nullable()->constrained('reports')->nullOnDelete();
            $t->dateTime('start_time');
            $t->dateTime('end_time');
            $t->enum('status', ['available', 'requested', 'confirmed', 'cancelled'])->default('available');
            $t->string('student_note', 255)->nullable();
            $t->timestamps();
        });

        Schema::create('educational_contents', function (Blueprint $t) {
            $t->id();
            $t->string('title', 200);
            $t->mediumText('body');
            $t->string('category', 100)->nullable();
            $t->boolean('is_published')->default(false);
            $t->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $t->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('action', 80);
            $t->string('entity_type', 50)->nullable();
            $t->unsignedBigInteger('entity_id')->nullable();
            $t->json('detail')->nullable();
            $t->string('ip_address', 45)->nullable();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['entity_type', 'entity_id']);
        });
    }

    public function down(): void
    {
        foreach (['activity_logs', 'educational_contents', 'schedules', 'counseling_notes',
                  'counseling_sessions', 'ai_records', 'reports', 'report_categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};