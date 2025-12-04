<?php

namespace App\Console\Commands;

use App\Models\News;
use App\Support\ImageGen;
use Illuminate\Console\Command;

class GenerateNewsThumbs extends Command
{
    protected $signature = 'site:news-thumbs {--force : Regenera mesmo se já existir imagem}';
    protected $description = 'Gera imagens SVG de capa para notícias sem imagem';

    public function handle(): int
    {
        $force = (bool) $this->option('force');
        $count = 0;
        News::query()->orderBy('id')->chunk(100, function ($chunk) use (&$count, $force) {
            foreach ($chunk as $news) {
                if (!$force && $news->image) continue;
                $slug = $news->slug ?: 'post-'.$news->id;
                $path = ImageGen::newsThumb($news->title ?: 'Notícia', $slug);
                $news->image = $path;
                $news->save();
                $this->info("Gerada: #{$news->id} -> {$path}");
                $count++;
            }
        });
        $this->info("Total geradas: {$count}");
        return self::SUCCESS;
    }
}

