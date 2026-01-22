<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('announcements', 'title')) {
                $table->string('title')->after('id');
            }
            if (!Schema::hasColumn('announcements', 'content')) {
                $table->text('content')->after('title');
            }
            if (!Schema::hasColumn('announcements', 'type')) {
                $table->enum('type', ['general', 'event', 'important', 'maintenance'])->default('general')->after('content');
            }
            if (!Schema::hasColumn('announcements', 'priority')) {
                $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal')->after('type');
            }
            if (!Schema::hasColumn('announcements', 'target_audience')) {
                $table->enum('target_audience', ['all', 'organizations', 'advisers', 'students', 'staff'])->default('all')->after('priority');
            }
            if (!Schema::hasColumn('announcements', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('target_audience');
            }
            if (!Schema::hasColumn('announcements', 'expires_at')) {
                $table->timestamp('expires_at')->nullable()->after('published_at');
            }
            if (!Schema::hasColumn('announcements', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('expires_at');
            }
            if (!Schema::hasColumn('announcements', 'is_pinned')) {
                $table->boolean('is_pinned')->default(false)->after('is_active');
            }
            if (!Schema::hasColumn('announcements', 'created_by')) {
                $table->string('created_by')->nullable()->after('is_pinned');
            }
            if (!Schema::hasColumn('announcements', 'organization_id')) {
                $table->unsignedBigInteger('organization_id')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('announcements', 'attachment_path')) {
                $table->string('attachment_path')->nullable()->after('organization_id');
            }
            if (!Schema::hasColumn('announcements', 'views_count')) {
                $table->unsignedInteger('views_count')->default(0)->after('attachment_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $columns = ['title', 'content', 'type', 'priority', 'target_audience', 'published_at', 
                       'expires_at', 'is_active', 'is_pinned', 'created_by', 'organization_id', 
                       'attachment_path', 'views_count'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('announcements', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};