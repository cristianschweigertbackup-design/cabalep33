<?php

namespace Database\Seeders;

use App\Models\DonationPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DonationPackageSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('donation_packages')) {
            $this->command?->warn('Tabela donation_packages não encontrada. Execute as migrações antes de rodar este seeder.');
            return;
        }

        $packages = [
            [
                'name' => 'Pacote Iniciante',
                'slug' => 'pacote-iniciante',
                'highlight_label' => 'Mais vendido',
                'is_featured' => true,
                'items_count' => 1,
                'stock' => 9726,
                'price' => 50.00,
                'ecoin' => 500,
                'currency' => 'BRL',
                'image_path' => 'images/donations/starter.jpg',
                'button_label' => 'Finalizar compra',
                'sort_order' => 10,
                'description' => 'Um impulso inicial perfeito para quem começa agora no servidor.',
            ],
            [
                'name' => 'Pacote Aprendiz',
                'slug' => 'pacote-aprendiz',
                'highlight_label' => 'Mais vendido',
                'is_featured' => true,
                'items_count' => 1,
                'stock' => 9840,
                'price' => 100.00,
                'ecoin' => 1100,
                'currency' => 'BRL',
                'image_path' => 'images/donations/apprentice.jpg',
                'button_label' => 'Finalizar compra',
                'sort_order' => 20,
                'description' => 'Conteúdo adicional para evoluir com conforto e estilo.',
            ],
            [
                'name' => 'Pacote Aventureiro',
                'slug' => 'pacote-aventureiro',
                'highlight_label' => 'Mais vendido',
                'is_featured' => true,
                'items_count' => 1,
                'stock' => 9941,
                'price' => 150.00,
                'ecoin' => 1700,
                'currency' => 'BRL',
                'image_path' => 'images/donations/adventurer.jpg',
                'button_label' => 'Finalizar compra',
                'sort_order' => 30,
                'description' => 'Recursos essenciais para quem vive intensamente cada batalha.',
            ],
            [
                'name' => 'Pacote Lendário',
                'slug' => 'pacote-lendario',
                'highlight_label' => 'Exclusivo',
                'is_featured' => false,
                'items_count' => 1,
                'stock' => 2500,
                'price' => 250.00,
                'ecoin' => 3200,
                'currency' => 'BRL',
                'image_path' => 'images/donations/legendary.jpg',
                'button_label' => 'Finalizar compra',
                'sort_order' => 40,
                'description' => 'Itens raros e benefícios premium para se destacar no ranking.',
            ],
        ];

        foreach ($packages as $package) {
            $data = $package;
            $slug = $data['slug'];
            unset($data['slug']);

            DonationPackage::updateOrCreate(
                ['slug' => $slug],
                $data
            );
        }
    }
}
