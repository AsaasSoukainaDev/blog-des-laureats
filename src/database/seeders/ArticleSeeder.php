<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'decouvrir-le-developpement-web',
                'title' => 'Découvrir le développement web',
                'excerpt' => 'Les bases pour commencer dans le développement web.',
                'content' => 'HTML, CSS et JavaScript sont les technologies essentielles pour créer des sites web.',
                'author_name' => 'Sara',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'slug' => 'conseils-pour-reussir-son-stage',
                'title' => 'Conseils pour réussir son stage',
                'excerpt' => 'Quelques conseils pour bien préparer son premier stage.',
                'content' => 'Préparez votre CV, développez vos compétences et apprenez à travailler en équipe.',
                'author_name' => 'Youssef',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'slug' => 'apprendre-laravel',
                'title' => 'Pourquoi apprendre Laravel ?',
                'excerpt' => 'Découvrez les avantages du framework Laravel.',
                'content' => 'Laravel facilite le développement des applications web grâce à ses outils et son architecture.',
                'author_name' => 'Sara',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now()->subDays(6),
            ],
            [
                'slug' => 'importance-du-travail-en-equipe',
                'title' => 'L’importance du travail en équipe',
                'excerpt' => 'Le travail en équipe est essentiel dans un projet informatique.',
                'content' => 'La communication et le partage des tâches permettent de réussir un projet collectif.',
                'author_name' => 'Mohamed',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now()->subDays(4),
            ],
            [
                'slug' => 'construire-son-portfolio',
                'title' => 'Comment construire son portfolio ?',
                'excerpt' => 'Présentez vos compétences et vos projets dans un portfolio.',
                'content' => 'Un portfolio permet de montrer ses réalisations et de valoriser son expérience professionnelle.',
                'author_name' => 'Youssef',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'slug' => 'mon-prochain-article',
                'title' => 'Mon prochain article',
                'excerpt' => 'Un brouillon en cours de préparation.',
                'content' => 'Cet article sera complété avant sa publication.',
                'author_name' => 'Sara',
                'reading_time' => 1,
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}