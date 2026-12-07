<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Which training session / formation / duty the merit or demerit was earned in.
        // Nullable so entries logged before this change stay valid.
        Schema::table('merit_demerit_entries', function (Blueprint $table) {
            $table->foreignId('session_id')->nullable()->after('entry_date')
                ->constrained('training_sessions', 'session_id');
        });
    }

    public function down(): void
    {
        Schema::table('merit_demerit_entries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('session_id');
        });
    }
};
