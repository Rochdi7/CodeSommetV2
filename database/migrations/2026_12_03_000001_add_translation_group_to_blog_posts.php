<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Blog bilingue : les versions FR et EN d'un même article partagent la même
     * valeur translation_group (hreflang réciproques, sélecteur de langue).
     * Chaque version garde son propre slug, son contenu et ses métadonnées.
     */
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('translation_group', 191)->nullable()->after('language')->index();
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropIndex(['translation_group']);
            $table->dropColumn('translation_group');
        });
    }
};
