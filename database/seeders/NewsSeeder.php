<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Abertura do Servidor',
                'excerpt' => 'Cabal Private no ar! Registre-se e venha jogar.',
                'content' => "Estamos felizes em anunciar a abertura oficial do servidor. Prepare-se para aventuras!",
            ],
            [
                'title' => 'Evento de XP em Dobro',
                'excerpt' => 'Aproveite o fim de semana com XP em dobro para todos.',
                'content' => "Do sábado às 00:00 até domingo às 23:59, ganhe XP em dobro.",
            ],
            [
                'title' => 'Patch de Balanceamento',
                'excerpt' => 'Ajustes nas classes e correções de bugs.',
                'content' => "Aplicamos ajustes em várias habilidades e corrigimos problemas reportados.",
            ],
        ];

        foreach ($items as $item) {
            $slug = Str::slug($item['title']);
            News::updateOrCreate(
                ['slug' => $slug],
                array_merge($item, ['slug' => $slug, 'status' => 'published'])
            );
        }
    }
}
