<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Analyseur de site : le bloc « rapport complet par e-mail » propose aussi
     * un numéro WhatsApp facultatif, pour que l'équipe puisse rappeler le lead.
     */
    public function up(): void
    {
        Schema::table('tool_report_requests', function (Blueprint $table) {
            $table->string('phone', 32)->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('tool_report_requests', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }
};
