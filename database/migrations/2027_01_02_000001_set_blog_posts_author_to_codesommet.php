<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tous les articles du blog sont signés « CodeSommet ». Données seulement :
     * updated_at (dateModified dans le JSON-LD) n'est pas modifié.
     */
    public function up(): void
    {
        DB::table('blog_posts')->update(['author' => 'CodeSommet']);
    }

    public function down(): void
    {
        // Les anciennes signatures ne sont pas conservées : pas de retour arrière.
    }
};
