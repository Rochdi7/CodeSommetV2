<?php

use App\Models\BlogPost;
use Database\Seeders\BlogTranslationsSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Blog bilingue (3 décembre 2026), données seulement :
     * - l'article invité « vet-morocco-tour-companies », rédigé en anglais mais
     *   enregistré en français, passe en language = en : il est désormais servi sous
     *   /en/blog/vet-morocco-tour-companies (l'ancienne URL /blog/… redirige en 301).
     *   Contenu, liens et attribut « liens sponsorisés » inchangés ;
     * - création des traductions (BlogTranslationsSeeder) : version anglaise des
     *   7 articles français et version française de l'article invité, reliées à leur
     *   original par translation_group. Une traduction dont l'original n'existe pas
     *   est ignorée ; les articles existants ne sont pas modifiés (seul leur
     *   translation_group est renseigné).
     */
    public function up(): void
    {
        if (! Schema::hasTable('blog_posts') || ! Schema::hasColumn('blog_posts', 'translation_group')) {
            return;
        }

        $vet = BlogPost::where('slug', 'vet-morocco-tour-companies')->first();
        if ($vet) {
            $vet->language = 'en';
            $vet->translation_group = $vet->translation_group ?: $vet->slug;
            $vet->save();
        }

        (new BlogTranslationsSeeder())->sync(createMissing: true);
    }

    public function down(): void
    {
        $slugs = [
            'how-much-does-a-website-cost-in-morocco',
            'ecommerce-in-morocco-guide-to-launching-an-online-store',
            'fintech-website-7-elements-that-reassure-visitors',
            'telemedicine-website-for-clinics-what-to-include',
            'custom-lms-vs-edtech-product-which-e-learning-platform',
            'real-estate-website-structure-listings-for-seo-and-conversion',
            'build-a-saas-platform-mvp-multi-tenancy-billing-where-to-start',
            'comment-verifier-une-agence-de-circuits-au-maroc',
        ];

        BlogPost::whereIn('slug', $slugs)->get()->each(function (BlogPost $post) {
            $post->tags()->detach();
            $post->delete();
        });

        BlogPost::where('slug', 'vet-morocco-tour-companies')->update(['language' => 'fr']);
    }
};
