<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Langue réelle du contenu d'un article (les articles restent servis sous
     * /blog, interface FR) et liens externes rémunérés (rel="sponsored").
     * Schéma uniquement : les valeurs se règlent par article dans l'admin.
     */
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('language', 5)->default('fr')->after('content');
            $table->boolean('has_sponsored_links')->default(false)->after('language');
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn(['language', 'has_sponsored_links']);
        });
    }
};
