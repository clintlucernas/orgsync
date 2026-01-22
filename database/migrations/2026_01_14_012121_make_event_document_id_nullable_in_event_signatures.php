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
        // Drop the foreign key constraint first
        Schema::table('event_signatures', function (Blueprint $table) {
            $table->dropForeign(['event_document_id']);
        });

        // Modify the column to be nullable
        Schema::table('event_signatures', function (Blueprint $table) {
            $table->unsignedBigInteger('event_document_id')->nullable()->change();
        });

        // Re-add the foreign key with ON DELETE SET NULL
        Schema::table('event_signatures', function (Blueprint $table) {
            $table->foreign('event_document_id')
                  ->references('id')
                  ->on('event_documents')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_signatures', function (Blueprint $table) {
            $table->dropForeign(['event_document_id']);
        });

        Schema::table('event_signatures', function (Blueprint $table) {
            $table->unsignedBigInteger('event_document_id')->nullable(false)->change();
        });

        Schema::table('event_signatures', function (Blueprint $table) {
            $table->foreign('event_document_id')
                  ->references('id')
                  ->on('event_documents')
                  ->onDelete('cascade');
        });
    }
};
