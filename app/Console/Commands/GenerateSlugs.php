<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Blog;
use Illuminate\Support\Str;

class GenerateSlugs extends Command
{
    protected $signature = 'blogs:generate-slugs';

    protected $description = 'Generation des slugs pour les blogs existants';

    public function handle()
    {
        $blogs = Blog::all();

        foreach ($blogs as $blog) {
            $blog->slug = Str::slug($blog->titre);
            $blog->save();
        }

        $this->info('Slugs générés avec succès pour tous les blogs.');
    }
}
