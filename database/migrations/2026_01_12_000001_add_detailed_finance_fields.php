<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('event_finance_reports', function (Blueprint $table) {
            // Add columns for detailed expenses, income, and sponsors
            if (!Schema::hasColumn('event_finance_reports', 'expense_items')) {
                $table->json('expense_items')->nullable()->after('expense_breakdown');
            }
            if (!Schema::hasColumn('event_finance_reports', 'income_items')) {
                $table->json('income_items')->nullable()->after('income_breakdown');
            }
            if (!Schema::hasColumn('event_finance_reports', 'sponsor_items')) {
                $table->json('sponsor_items')->nullable()->after('income_items');
            }
            if (!Schema::hasColumn('event_finance_reports', 'receipt_documents')) {
                $table->json('receipt_documents')->nullable()->after('supporting_document');
            }
        });
    }

    public function down()
    {
        Schema::table('event_finance_reports', function (Blueprint $table) {
            $table->dropColumn(['expense_items', 'income_items', 'sponsor_items', 'receipt_documents']);
        });
    }
};
