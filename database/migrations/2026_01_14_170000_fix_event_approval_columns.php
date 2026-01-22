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
                if (!Schema::hasColumn('events', 'sas_approved_by')) {
                    $table->string('sas_approved_by', 50)->nullable()->after('orgs_id');
                }
                if (!Schema::hasColumn('events', 'sas_approved_at')) {
                    $table->timestamp('sas_approved_at')->nullable()->after('sas_approved_by');
                }

                if (!Schema::hasColumn('events', 'adviser_approved_by')) {
                    $table->string('adviser_approved_by', 50)->nullable()->after('sas_approved_at');
                }
                if (!Schema::hasColumn('events', 'adviser_approved_at')) {
                    $table->timestamp('adviser_approved_at')->nullable()->after('adviser_approved_by');
                }

                if (!Schema::hasColumn('events', 'dean_approved_by')) {
                    $table->string('dean_approved_by', 50)->nullable()->after('adviser_approved_at');
                }
                if (!Schema::hasColumn('events', 'dean_approved_at')) {
                    $table->timestamp('dean_approved_at')->nullable()->after('dean_approved_by');
                }

                // Campus director column; prefer explicit name used in code
                if (!Schema::hasColumn('events', 'campus_director_approved_by')) {
                    $table->string('campus_director_approved_by', 50)->nullable()->after('dean_approved_at');
                }
                if (!Schema::hasColumn('events', 'campus_director_approved_at')) {
                    $table->timestamp('campus_director_approved_at')->nullable()->after('campus_director_approved_by');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                $cols = [
                    'sas_approved_by','sas_approved_at',
                    'adviser_approved_by','adviser_approved_at',
                    'dean_approved_by','dean_approved_at',
                    'campus_director_approved_by','campus_director_approved_at'
                ];
                foreach ($cols as $c) {
                    if (Schema::hasColumn('events', $c)) {
                        $table->dropColumn($c);
                    }
                }
            });
        }
    }
};
