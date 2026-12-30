<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ai_records', function (Blueprint $t) {
            $t->json('student_efforts')->nullable()->after('key_points');
        });
    }

    public function down(): void
    {
        Schema::table('ai_records', function (Blueprint $t) {
            $t->dropColumn('student_efforts');
        });
    }
};