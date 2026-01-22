<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                if (!Schema::hasColumn('events', 'sas_rejected_at')) {
                    $table->timestamp('sas_rejected_at')->nullable()->after('sas_approved_at');
                }
                if (!Schema::hasColumn('events', 'adviser_rejected_at')) {
                    $table->timestamp('adviser_rejected_at')->nullable()->after('adviser_approved_at');
                }
                if (!Schema::hasColumn('events', 'dean_rejected_at')) {
                    $table->timestamp('dean_rejected_at')->nullable()->after('dean_approved_at');
                }
                if (!Schema::hasColumn('events', 'campus_director_rejected_at')) {
                    $table->timestamp('campus_director_rejected_at')->nullable()->after('dean_rejected_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                $columns = [
                    'sas_rejected_at',
                    'adviser_rejected_at',
                    'dean_rejected_at',
                    'campus_director_rejected_at'
                ];
                foreach ($columns as $c) {
                    if (Schema::hasColumn('events', $c)) {
                        $table->dropColumn($c);
                    }
                }
            });
        }
    }
};
