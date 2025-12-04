<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedShopCategories();
        $this->seedGlobalItems();
    }

    private function seedShopCategories(): void
    {
        if (!Schema::hasTable('shop_categories')) {
            return;
        }

        $categories = [
            [
                'id' => 1,
                'name' => 'Upgrades',
                'deleted_at' => $this->timestamp('2025-08-03 09:09:26.887'),
                'created_at' => $this->timestamp('2025-07-29 23:49:41.713'),
                'updated_at' => $this->timestamp('2025-08-03 09:09:26.887'),
            ],
            [
                'id' => 2,
                'name' => 'Miscellaneous',
                'deleted_at' => $this->timestamp('2025-08-03 09:09:28.667'),
                'created_at' => $this->timestamp('2025-07-29 23:49:41.743'),
                'updated_at' => $this->timestamp('2025-08-03 09:09:28.667'),
            ],
            [
                'id' => 3,
                'name' => 'Armas Demonite',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-03 09:09:58.810'),
                'updated_at' => $this->timestamp('2025-08-03 09:09:58.810'),
            ],
            [
                'id' => 4,
                'name' => 'Armaduras Demonite',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-03 11:28:56.017'),
                'updated_at' => $this->timestamp('2025-08-03 11:28:56.017'),
            ],
            [
                'id' => 5,
                'name' => 'Luvas Demonite [Max-Taxa]',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-04 11:14:55.290'),
                'updated_at' => $this->timestamp('2025-08-04 12:00:43.633'),
            ],
            [
                'id' => 6,
                'name' => 'Botas Demonite',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-04 11:15:06.213'),
                'updated_at' => $this->timestamp('2025-08-04 11:15:06.213'),
            ],
            [
                'id' => 7,
                'name' => 'Máscara Demonite',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-04 11:15:35.817'),
                'updated_at' => $this->timestamp('2025-08-04 11:15:35.817'),
            ],
            [
                'id' => 8,
                'name' => 'Acessórios',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-04 12:46:33.933'),
                'updated_at' => $this->timestamp('2025-08-04 12:46:33.933'),
            ],
            [
                'id' => 9,
                'name' => 'Moto Astral',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-07 10:20:07.110'),
                'updated_at' => $this->timestamp('2025-08-07 10:20:07.110'),
            ],
            [
                'id' => 10,
                'name' => 'Dragonas Demonite',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-07 18:09:46.847'),
                'updated_at' => $this->timestamp('2025-08-07 18:09:46.847'),
            ],
            [
                'id' => 11,
                'name' => 'Cartão de Presente',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-15 11:47:40.753'),
                'updated_at' => $this->timestamp('2025-08-20 16:19:20.307'),
            ],
            [
                'id' => 12,
                'name' => 'Luvas Demonite [Full Amp]',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-08-17 12:48:02.420'),
                'updated_at' => $this->timestamp('2025-08-17 12:48:02.420'),
            ],
            [
                'id' => 13,
                'name' => 'Effector',
                'deleted_at' => $this->timestamp('2025-08-20 18:51:09.257'),
                'created_at' => $this->timestamp('2025-08-20 15:16:04.027'),
                'updated_at' => $this->timestamp('2025-08-20 18:51:09.257'),
            ],
            [
                'id' => 14,
                'name' => 'Apri. de Pets',
                'deleted_at' => $this->timestamp('2025-09-16 19:49:33.487'),
                'created_at' => $this->timestamp('2025-09-16 19:47:03.270'),
                'updated_at' => $this->timestamp('2025-09-16 19:49:33.487'),
            ],
            [
                'id' => 15,
                'name' => 'Roleta da Sorte',
                'deleted_at' => null,
                'created_at' => $this->timestamp('2025-10-16 11:24:47.673'),
                'updated_at' => $this->timestamp('2025-10-16 11:24:47.673'),
            ],
        ];

        $now = $this->currentTimestamp();

        $categories = array_values(array_map(function (array $category) use ($now) {
            $category['deleted_at'] = null;
            $category['created_at'] = $now;
            $category['updated_at'] = $now;
            return $category;
        }, array_filter($categories, fn (array $category) => $category['deleted_at'] === null)));

        $connection = DB::connection();

        $connection->transaction(function () use ($connection, $categories) {
            $connection->table('shop_categories')->delete();
            $connection->unprepared('SET IDENTITY_INSERT [dbo].[shop_categories] ON');

            try {
                $connection->table('shop_categories')->insert($categories);
            } finally {
                $connection->unprepared('SET IDENTITY_INSERT [dbo].[shop_categories] OFF');
            }
        });
    }

    private function seedGlobalItems(): void
    {
        if (!Schema::hasTable('global_items')) {
            return;
        }

        $items = $this->globalItemsPayload();

        if ($items === []) {
            return;
        }

        $connection = DB::connection();

        $connection->transaction(function () use ($connection, $items) {
            $connection->table('global_items')->delete();
            $connection->unprepared('SET IDENTITY_INSERT [dbo].[global_items] ON');

            try {
                $connection->table('global_items')->insert($items);
            } finally {
                $connection->unprepared('SET IDENTITY_INSERT [dbo].[global_items] OFF');
            }
        });
    }

    private function globalItemsPayload(): array
    {
        $raw = trim($this->rawGlobalItemsData());

        if ($raw === '') {
            return [];
        }

        $lines = preg_split("/\r?\n/", $raw);
        $rows = [];
        $current = '';

        foreach ($lines as $line) {
            $line = rtrim($line, "\r");
            if ($line === '') {
                continue;
            }

            if (preg_match('/^\d+\|/', $line)) {
                if ($current !== '') {
                    $rows[] = $current;
                }
                $current = $line;
                continue;
            }

            if ($current === '') {
                continue;
            }

            $current .= "\n" . $line;
        }

        if ($current !== '') {
            $rows[] = $current;
        }

        $now = $this->currentTimestamp();

        $items = array_map(function (string $row) use ($now) {
            $parts = explode('|', $row);

            if (count($parts) !== 17) {
                throw new RuntimeException("Row must have 17 columns: {$row}");
            }

            [
                $id,
                $itemableId,
                $itemableType,
                $name,
                $itemIdx,
                $optIdx,
                $boundIdx,
                $durationIdx,
                $upgradeIdx,
                $quantity,
                $description,
                $deletedAt,
                $createdAt,
                $updatedAt,
                $divineIdx,
                $extremeIdx,
                $sendType,
            ] = $parts;

            $deletedAtNormalized = $this->timestamp($deletedAt);

            if ($deletedAtNormalized !== null) {
                return null;
            }

            return [
                'id' => (int) trim($id),
                'itemable_id' => (int) trim($itemableId),
                'itemable_type' => trim($itemableType),
                'name' => trim($name),
                'item_idx' => (int) trim($itemIdx),
                'opt_idx' => (int) trim($optIdx),
                'bound_idx' => (int) trim($boundIdx),
                'duration_idx' => (int) trim($durationIdx),
                'upgrade_idx' => (int) trim($upgradeIdx),
                'quantity' => (int) trim($quantity),
                'description' => $this->valueOrNull($description, preserveWhitespace: true),
                'deleted_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
                'divine_idx' => (int) trim($divineIdx),
                'extreme_idx' => (int) trim($extremeIdx),
                'send_type' => (int) trim($sendType),
            ];
        }, $rows);

        return array_values(array_filter($items));
    }

    private function rawGlobalItemsData(): string
    {
        return <<<'DATA'
id|itemable_id|itemable_type|name|item_idx|opt_idx|bound_idx|duration_idx|upgrade_idx|quantity|description|deleted_at|created_at|updated_at|divine_idx|extreme_idx|send_type
2|1|App\Models\Web\Shop\Item|[Fantasia] Fantasia do Halloween - Capacete de Abóbora|1013|0|0|0|0|1|NULL|2025-07-31 09:39:12.577|2025-07-31 09:38:55.300|2025-07-31 09:39:12.577|0|0|0
6|2|App\Models\Web\Shop\Item|Montante de Mithril|100|806888660|4096|0|163840|1|NULL|2025-07-31 11:07:41.513|2025-07-31 11:03:08.260|2025-07-31 11:07:41.513|0|0|0
26|3|App\Models\Web\Shop\Item|Espada de Demonite|33556379|806692084|4096|0|163840|1|NULL|2025-08-03 09:09:10.133|2025-08-03 08:52:37.357|2025-08-03 09:09:10.133|1030792151040|30064771072|0
27|4|App\Models\Web\Shop\Item|Battle Pass 300 Points|101011111|0|0|0|0|1|NULL|2025-08-03 08:55:19.677|2025-08-03 08:54:27.427|2025-08-03 08:55:19.677|0|0|0
28|5|App\Models\Web\Shop\Item|Espada de Demonite|33556379|806692084|4096|0|163840|1|NULL|2025-08-03 10:32:55.123|2025-08-03 09:11:43.187|2025-08-03 10:32:55.123|1030792151040|30064771072|0
29|6|App\Models\Web\Shop\Item|Chakram de Demonite|33556382|806692084|4096|0|163840|1|NULL|NULL|2025-08-03 10:34:11.127|2025-08-03 10:34:11.127|1030792151040|30064771072|0
30|7|App\Models\Web\Shop\Item|Espada de Demonite|33556379|806692084|4096|0|163840|1|NULL|NULL|2025-08-03 10:35:31.317|2025-08-03 10:35:31.317|1030792151040|30064771072|0
31|8|App\Models\Web\Shop\Item|Katana de Demonite|33556378|806692084|4096|0|163840|1|NULL|NULL|2025-08-03 10:38:19.697|2025-08-03 10:38:19.697|1030792151040|30064771072|0
32|9|App\Models\Web\Shop\Item|Montante de Demonite|33556381|806692084|4096|0|163840|1|NULL|NULL|2025-08-03 10:41:09.093|2025-08-03 10:41:09.093|1030792151040|30064771072|0
33|10|App\Models\Web\Shop\Item|Cristal de Demonite|33556377|806692084|4096|0|163840|9999|NULL|NULL|2025-08-03 10:41:52.063|2025-08-04 07:21:46.730|1030792151040|30064771072|0
34|11|App\Models\Web\Shop\Item|Orbe de Demonite|33556376|806692084|4096|0|163840|1|NULL|2025-08-04 07:55:32.163|2025-08-04 07:18:59.637|2025-08-04 07:55:32.163|1030792151040|30064771072|0
35|12|App\Models\Web\Shop\Item|Orbe de Demonite|33556376|806692084|4096|0|163840|1|NULL|NULL|2025-08-04 07:56:28.293|2025-08-04 07:56:28.293|1030792151040|30064771072|0
36|13|App\Models\Web\Shop\Item|Armadura de Demonite (GU)|33556383|805320959|4096|0|163840|1|NULL|NULL|2025-08-04 10:44:32.750|2025-08-04 10:44:32.750|1030792151040|30064771072|0
37|14|App\Models\Web\Shop\Item|Armadura de Demonite (GA)|33556384|805320959|4096|0|163840|9999|NULL|NULL|2025-08-04 10:47:35.227|2025-08-04 10:47:44.230|1030792151040|30064771072|0
38|15|App\Models\Web\Shop\Item|Armadura de Demonite (GL)|33556385|805320959|4096|0|163840|9999|NULL|NULL|2025-08-04 10:48:38.710|2025-08-04 11:13:07.347|1030792151040|30064771072|0
39|16|App\Models\Web\Shop\Item|Traje de Demonite (EA)|33556386|805320959|4096|0|163840|9999|NULL|NULL|2025-08-04 11:11:51.173|2025-08-04 11:12:58.737|1030792151040|30064771072|0
40|17|App\Models\Web\Shop\Item|Traje de Demonite (AA)|33556387|805321215|4096|0|163840|9999|NULL|NULL|2025-08-04 11:12:48.507|2025-08-04 12:30:25.733|1030792151040|30064771072|0
41|18|App\Models\Web\Shop\Item|Traje de Demonite (AT)|33556388|805321215|4096|0|163840|9999|NULL|NULL|2025-08-04 11:14:26.477|2025-08-04 11:43:05.640|1030792151040|30064771072|0
42|19|App\Models\Web\Shop\Item|Quimono de Demonite (DU)|33556389|805320959|4096|0|163840|1|NULL|NULL|2025-08-04 11:17:03.463|2025-08-04 11:17:03.463|1030792151040|30064771072|0
43|20|App\Models\Web\Shop\Item|Quimono de Demonite (MA)|33556390|805321215|4096|0|163840|9999|NULL|NULL|2025-08-04 11:20:11.260|2025-08-04 11:43:14.390|1030792151040|30064771072|0
44|21|App\Models\Web\Shop\Item|Quimono de Demonite (MN)|33557110|805321215|4096|0|163840|9999|NULL|NULL|2025-08-04 11:21:31.300|2025-08-04 11:43:22.147|1030792151040|30064771072|0
45|22|App\Models\Web\Shop\Item|Elmo de Demonite (GU)|33556407|806692084|4096|0|163840|9999|NULL|NULL|2025-08-04 11:36:24.867|2025-08-04 11:43:30.033|1030792151040|30064771072|0
46|23|App\Models\Web\Shop\Item|Elmo de Demonite (GA)|33556408|806692084|4096|0|163840|9999|NULL|NULL|2025-08-04 11:39:53.777|2025-08-04 11:43:44.777|1030792151040|30064771072|0
47|24|App\Models\Web\Shop\Item|Visor de Demonite (GL)|33556409|806692084|4096|0|163840|9999|NULL|NULL|2025-08-04 11:42:57.343|2025-08-04 11:43:51.917|1030792151040|30064771072|0
48|25|App\Models\Web\Shop\Item|Visor de Demonite (EA)|33556410|806692084|4096|0|163840|9999|NULL|NULL|2025-08-04 11:44:38.097|2025-08-04 11:45:30.053|1030792151040|30064771072|0
49|26|App\Models\Web\Shop\Item|Visor de Demonite (AA)|33556411|0|4096|0|163840|1|NULL|2025-08-04 11:45:21.617|2025-08-04 11:45:16.313|2025-08-04 11:45:21.617|1030792151040|30064771072|0
50|27|App\Models\Web\Shop\Item|Visor de Demonite (AA)|33556411|806692084|4096|0|163840|1|NULL|NULL|2025-08-04 11:46:47.107|2025-08-04 11:46:47.107|1030792151040|30064771072|0
51|28|App\Models\Web\Shop\Item|Visor de Demonite (AT)|33556412|806692084|4096|0|163840|9999|NULL|NULL|2025-08-04 11:47:33.547|2025-08-04 11:47:44.787|1030792151040|30064771072|0
52|29|App\Models\Web\Shop\Item|Máscara de Demonite (DU)|33556413|806692084|4096|0|163840|1|NULL|NULL|2025-08-04 11:48:33.393|2025-08-04 11:48:33.393|1030792151040|30064771072|0
53|30|App\Models\Web\Shop\Item|Máscara de Demonite (MA)|33556414|806692084|4096|0|163840|1|NULL|NULL|2025-08-04 11:49:10.897|2025-08-04 11:49:10.897|1030792151040|30064771072|0
54|31|App\Models\Web\Shop\Item|Máscara de Demonite (MN)|33557113|806692084|4096|0|163840|1|NULL|NULL|2025-08-04 11:55:07.903|2025-08-04 11:55:07.903|1030792151040|30064771072|0
55|32|App\Models\Web\Shop\Item|Manopla de Demonite (GU)|33556391|807935231|4096|0|163840|1|NULL|NULL|2025-08-04 11:57:51.707|2025-08-04 11:57:51.707|1030792151040|30064771072|0
56|33|App\Models\Web\Shop\Item|Manopla de Demonite (GA)|33556392|807935231|4096|0|163840|1|NULL|NULL|2025-08-04 12:03:16.023|2025-08-04 12:03:16.023|1030792151040|30064771072|0
57|34|App\Models\Web\Shop\Item|Manopla de Demonite (GL)|33556393|807935231|4096|0|163840|1|NULL|NULL|2025-08-04 12:04:31.520|2025-08-04 12:04:31.520|1030792151040|30064771072|0
58|35|App\Models\Web\Shop\Item|Luva de Demonite (EA)|33556394|807935231|4096|0|163840|1|NULL|NULL|2025-08-04 12:11:25.253|2025-08-04 12:11:25.253|1030792151040|30064771072|0
59|36|App\Models\Web\Shop\Item|Luva de Demonite (AA)|33556395|808000767|4096|0|163840|1|NULL|NULL|2025-08-04 12:14:30.230|2025-08-04 12:14:30.230|1030792151040|30064771072|0
60|37|App\Models\Web\Shop\Item|Luva de Demonite (AT)|33556396|808000767|4096|0|163840|1|NULL|NULL|2025-08-04 12:16:18.017|2025-08-04 12:16:18.017|1030792151040|30064771072|0
61|38|App\Models\Web\Shop\Item|Punho de Demonite (MA)|33556398|808000767|4096|0|163840|1|NULL|NULL|2025-08-04 12:17:29.503|2025-08-04 12:17:29.503|1030792151040|30064771072|0
62|39|App\Models\Web\Shop\Item|Punho de Demonite (MN)|33557111|808000767|4096|0|163840|1|NULL|NULL|2025-08-04 12:18:16.863|2025-08-04 12:18:16.863|1030792151040|30064771072|0
63|40|App\Models\Web\Shop\Item|Punho de Demonite (DU)|33556397|807935231|4096|0|163840|1|NULL|NULL|2025-08-04 12:19:18.860|2025-08-04 12:19:18.860|1030792151040|30064771072|0
64|41|App\Models\Web\Shop\Item|Greva de Demonite (GU)|33556399|805320959|4096|0|163840|9999|NULL|NULL|2025-08-04 12:20:33.677|2025-08-04 12:20:57.513|1030792151040|30064771072|0
65|42|App\Models\Web\Shop\Item|Greva de Demonite (GA)|33556400|805320959|4096|0|163840|1|NULL|NULL|2025-08-04 12:26:17.220|2025-08-04 12:26:17.220|1030792151040|30064771072|0
66|43|App\Models\Web\Shop\Item|Greva de Demonite (GL)|33556401|805320959|4096|0|163840|1|NULL|NULL|2025-08-04 12:27:00.690|2025-08-04 12:27:00.690|1030792151040|30064771072|0
67|44|App\Models\Web\Shop\Item|Coturno de Demonite (EA)|33556402|805320959|4096|0|163840|1|NULL|NULL|2025-08-04 12:29:47.817|2025-08-04 12:29:47.817|1030792151040|30064771072|0
68|45|App\Models\Web\Shop\Item|Coturno de Demonite (AA)|33556403|805321215|4096|0|163840|1|NULL|NULL|2025-08-04 12:31:25.263|2025-08-04 12:31:25.263|1030792151040|30064771072|0
69|46|App\Models\Web\Shop\Item|Coturno de Demonite (AT)|33556404|805321215|4096|0|163840|1|NULL|NULL|2025-08-04 12:32:26.107|2025-08-04 12:32:26.107|1030792151040|30064771072|0
70|47|App\Models\Web\Shop\Item|Sapatilha de Demonite (DU)|33556405|805320959|4096|0|163840|1|NULL|NULL|2025-08-04 12:34:04.067|2025-08-04 12:34:04.067|1030792151040|30064771072|0
71|48|App\Models\Web\Shop\Item|Sapatilha de Demonite (MA)|33556406|805321215|4096|0|163840|1|NULL|NULL|2025-08-04 12:35:50.840|2025-08-04 12:35:50.840|1030792151040|30064771072|0
72|49|App\Models\Web\Shop\Item|Sapatilha de Demonite (MN)|33557112|805321215|4096|0|163840|1|NULL|NULL|2025-08-04 12:36:57.173|2025-08-04 12:36:57.173|1030792151040|30064771072|0
73|50|App\Models\Web\Shop\Item|Anel da Yul|33556688|0|4096|0|0|9999|NULL|2025-08-07 18:07:36.617|2025-08-07 08:04:14.363|2025-08-07 18:07:36.617|0|0|0
74|51|App\Models\Web\Shop\Item|Amuleto da Yul|33679569|0|4096|0|0|9999|NULL|NULL|2025-08-07 08:05:15.277|2025-08-07 08:06:59.507|0|0|0
75|52|App\Models\Web\Shop\Item|Brinco da Yul|33679570|0|4096|0|0|9999|NULL|NULL|2025-08-07 08:06:41.007|2025-08-07 08:06:50.713|0|0|0
76|53|App\Models\Web\Shop\Item|Bracelete da Yul|33679571|0|4096|0|0|9999|NULL|NULL|2025-08-07 08:10:29.650|2025-08-07 10:27:31.767|0|0|0
77|54|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|805321209|4096|0|163840|9999|NULL|2025-08-07 10:29:54.470|2025-08-07 10:21:50.587|2025-08-07 10:29:54.470|1030792151040|30064771072|0
78|55|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|805321209|4096|0|163840|1|NULL|2025-08-07 11:07:07.247|2025-08-07 10:31:25.880|2025-08-07 11:07:07.247|1030792151040|25769803776|0
84|56|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|805318906|4096|0|163840|1|NULL|2025-08-12 12:06:15.637|2025-08-07 11:07:56.570|2025-08-12 12:06:15.637|1030792151040|25769803776|0
85|57|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|805318906|1572864|1|163840|1|TEST ONLY|2025-08-07 11:12:31.080|2025-08-07 11:12:24.920|2025-08-07 11:12:31.080|1030792151040|30064771072|0
86|58|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|805318906|4096|0|163840|1|NULL|2025-08-12 12:06:12.527|2025-08-07 11:13:01.717|2025-08-12 12:06:12.527|1030792151040|25769803776|0
87|59|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|805318906|1572864|1|163840|1|TEST|2025-08-07 11:27:14.787|2025-08-07 11:27:09.257|2025-08-07 11:27:14.787|1030792151040|25769803776|0
90|60|App\Models\Web\Shop\Item|Broche do Chefe Laxar (Alto)|33557263|0|4096|0|0|9999|NULL|2025-08-26 10:14:28.217|2025-08-07 15:42:44.457|2025-08-26 10:14:28.217|0|0|0
91|61|App\Models\Web\Shop\Item|Talismã do Caos e Ruína|33555355|0|4096|0|0|1|NULL|NULL|2025-08-07 15:44:56.943|2025-08-07 15:44:56.943|0|0|0
95|62|App\Models\Web\Shop\Item|Arcana do Guardião|33556103|0|4096|0|163840|9999|<body bgcolor="#1a1a1a">

    <!-- Título da opção -->
    <font color="#DAA520" face="Arial" size="3">
        Opção
    </font><br>

    <!-- Subtítulo -->
    <font color="#DCDCDC" face="Arial" size="3">
        Defesa
    </font>

    <!-- Linha divisória -->
    <hr color="#444444" size="1" width="200" align="left">

    <!-- Estatística inicial -->
    <font color="#DCDCDC" face="Arial" size="3">
        Defesa +30
    </font>

    <!-- Linha divisória destaque -->
    <hr color="#444444" size="1" width="200" align="left">

    <!-- Atributos -->
    <font color="#FF4500" face="Arial" size="3">
        Defesa +400<br>
        Evasão +360<br>
        Redução de Danos +125<br>
        Ign. Perfuração +125<br>
        Dano Final Reduzido +7%<br>
        HP +320<br>
        Ign. Acerto +220<br>
        PVE Dano Critico +12%<br>
        PVE Todas as Téc. Amp. +6%<br>
    </font>

</body>|NULL|2025-08-07 17:17:31.857|2025-08-27 09:04:39.003|0|0|0
96|63|App\Models\Web\Shop\Item|Arcana do Caos|33555715|0|4096|0|163840|9999|<body bgcolor="#1a1a1a">

    <!-- Título da opção -->
    <font color="#DAA520" face="Arial" size="3">
        Opção
    </font><br>

    <!-- Subtítulo -->
    <font color="#DCDCDC" face="Arial" size="3">
        Ataque
    </font>

    <!-- Linha divisória -->
    <hr color="#444444" size="1" width="200" align="left">

    <!-- Estatística inicial -->
    <font color="#DCDCDC" face="Arial" size="3">
        HP +50
    </font>

    <!-- Linha divisória destaque -->
    <hr color="#444444" size="1" width="200" align="left">

    <!-- Atributos -->
    <font color="#FF4500" face="Arial" size="3">
        Aum. todos os ataques +170<br>
        Danos Críticos +32%<br>
        Aum. todas as técnicas Amp +21%<br>
        Acerto +250<br>
        Perfuração +80<br>
        HP +260<br>
        Ign. Redução de Dano +60<br>
        Cancelar Ign. Perfuração +30<br>
        Ign. Res. Taxa Crítica +3%<br>
    </font>

</body>|NULL|2025-08-07 18:04:13.823|2025-08-27 08:39:39.140|0|0|0
97|64|App\Models\Web\Shop\Item|Arcana da Ordem|33555716|0|4096|0|163840|9999|<body bgcolor="#1a1a1a">

    <!-- Título da opção -->
    <font color="#DAA520" face="Arial" size="3">
        Opção
    </font><br>

    <!-- Subtítulo -->
    <font color="#DCDCDC" face="Arial" size="3">
        Defesa
    </font>

    <!-- Linha divisória -->
    <hr color="#444444" size="1" width="200" align="left">

    <!-- Estatística inicial -->
    <font color="#DCDCDC" face="Arial" size="3">
        HP +100
    </font>

    <!-- Linha divisória destaque -->
    <hr color="#444444" size="1" width="200" align="left">

    <!-- Atributos -->
    <font color="#FF4500" face="Arial" size="3">
        Defesa +360<br>
        Evasão +400<br>
        Res. Dano Critico +85%<br>
        Res. Téc. Amp. +42%<br>
        Ign. Perfuração +110<br>
        HP +450<br>
        Dano Critico PVP +12%<br>
        Todas Tec. Amp. PVP +6%<br>
        Res. Taxa Critica +3%<br>
    </font>

</body>|NULL|2025-08-07 18:05:23.873|2025-08-27 09:10:10.437|0|0|0
98|65|App\Models\Web\Shop\Item|Anel da Yul|33556688|0|4096|0|0|9999|<font color="#ffffff">
    Aum. todos os ataques +100<br>
	Aum. todas as téc. Amp. +14%<br>
    Taxa Crítica +17%<br>
</font>|NULL|2025-08-07 18:09:06.917|2025-08-27 08:19:33.273|0|0|0
99|66|App\Models\Web\Shop\Item|Dragona do Lutador de Demonite|33556416|0|4096|0|0|1|NULL|NULL|2025-08-07 18:10:57.200|2025-08-07 18:10:57.200|0|0|0
100|67|App\Models\Web\Shop\Item|Dragona da Ordem de Demonite|33556415|0|4096|0|0|1|NULL|NULL|2025-08-07 18:18:54.783|2025-08-07 18:18:54.783|0|0|0
101|68|App\Models\Web\Shop\Item|Dragona do Sábio de Demonite|33556417|0|4096|0|0|1|NULL|NULL|2025-08-07 18:19:34.430|2025-08-07 18:19:34.430|0|0|0
106|69|App\Models\Web\Shop\Item|Cinto do Guardião do Caos de Minesta|33554729|0|4096|0|163840|9999|<body bgcolor="#1a1a1a">

    <!-- Estatística inicial -->
    <font color="#DCDCDC" face="Arial" size="3">
        HP +10
    </font>

    <!-- Linha divisória destaque -->
    <hr color="#444444" size="1" width="200" align="left">

    <!-- Atributos -->
    <font color="#FF4500" face="Arial" size="3">
        HP +210<br>
        Defesa +140<br>
        Res. Dano Critico +39%<br>
        Res. Téc. Amp. +20%<br>
        Ign. Perfuração +80<br>
        Res. Taxa Critica +8%<br>
    </font>

</body>|NULL|2025-08-07 19:29:17.100|2025-08-27 09:16:43.950|0|0|0
107|70|App\Models\Web\Shop\Item|Cinto do Lutador do Caos de Minesta|33554730|0|4096|0|163840|9999|<body bgcolor="#1a1a1a">

    <!-- Estatística inicial -->
    <font color="#DCDCDC" face="Arial" size="3">
        HP +10
    </font>

    <!-- Linha divisória destaque -->
    <hr color="#444444" size="1" width="200" align="left">

    <!-- Atributos -->
    <font color="#FF4500" face="Arial" size="3">
        HP +210<br>
        Ataque +125<br>
        Danos Criticos +22%<br>
        Técnica Espada Amp. +14%<br>
        Acerto +110<br>
        Perfuração +80<br>
    </font>

</body>|NULL|2025-08-07 19:33:01.650|2025-08-27 09:18:50.343|0|0|0
108|71|App\Models\Web\Shop\Item|Cinto do Sábio do Caos de Minesta|33554731|0|4096|0|163840|9999|<body bgcolor="#1a1a1a">

    <!-- Estatística inicial -->
    <font color="#DCDCDC" face="Arial" size="3">
        HP +10
    </font>

    <!-- Linha divisória destaque -->
    <hr color="#444444" size="1" width="200" align="left">

    <!-- Atributos -->
    <font color="#FF4500" face="Arial" size="3">
        HP +210<br>
        Ataque Mágico +125<br>
        Danos Criticos +22%<br>
        Técnica Mágica Amp. +14%<br>
        Acerto +110<br>
        Perfuração +80<br>
    </font>

</body>|NULL|2025-08-07 19:33:50.053|2025-08-27 09:22:24.287|0|0|0
110|72|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|807410169|4096|0|163840|1|NULL|2025-08-15 11:13:02.550|2025-08-12 12:07:51.937|2025-08-15 11:13:02.550|412316860416|30064771072|0
143|73|App\Models\Web\Shop\Item|Armadura de Demonite (GU)|33556383|0|4096|0|163840|1|NULL|2025-08-15 11:02:00.333|2025-08-15 10:55:48.227|2025-08-15 11:02:00.333|1030792151040|30064771072|0
144|74|App\Models\Web\Shop\Item|Armadura de Demonite (GU)|33556383|805320959|4096|0|163840|1|NULL|2025-08-15 11:07:49.463|2025-08-15 11:02:58.160|2025-08-15 11:07:49.463|1030792151040|30064771072|0
145|75|App\Models\Web\Shop\Item|Traje de Demonite (AA)|33556387|805321215|4096|0|163840|1|NULL|2025-08-15 11:13:32.443|2025-08-15 11:10:10.893|2025-08-15 11:13:32.443|1030792151040|30064771072|0
146|76|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|805319924|4096|0|163840|1|NULL|NULL|2025-08-15 11:16:03.937|2025-08-15 11:16:03.937|1030792151040|25769803776|0
147|77|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|805321980|4096|0|163840|9999|NULL|NULL|2025-08-15 11:17:48.590|2025-08-20 15:05:22.027|1030792151040|25769803776|0
150|78|App\Models\Web\Shop\Item|Manopla de Demonite (GU)|33556391|805320959|4096|0|163840|1|NULL|NULL|2025-08-17 12:49:38.197|2025-08-17 12:49:38.197|1030792151040|30064771072|0
151|79|App\Models\Web\Shop\Item|Manopla de Demonite (GA)|33556392|805320959|4096|0|163840|1|NULL|NULL|2025-08-17 12:50:59.823|2025-08-17 12:50:59.823|1030792151040|30064771072|0
152|80|App\Models\Web\Shop\Item|Manopla de Demonite (GL)|33556393|805320959|4096|0|163840|1|NULL|NULL|2025-08-17 12:52:36.673|2025-08-17 12:52:36.673|1030792151040|30064771072|0
153|81|App\Models\Web\Shop\Item|Luva de Demonite (AA)|33556395|805321215|4096|0|163840|1|NULL|NULL|2025-08-17 13:10:28.410|2025-08-17 13:10:28.410|1030792151040|30064771072|0
154|82|App\Models\Web\Shop\Item|Luva de Demonite (EA)|33556394|805320959|4096|0|163840|1|NULL|NULL|2025-08-17 13:14:51.763|2025-08-17 13:14:51.763|1030792151040|30064771072|0
155|83|App\Models\Web\Shop\Item|Luva de Demonite (AT)|33556396|805321215|4096|0|163840|1|NULL|NULL|2025-08-17 13:16:44.593|2025-08-17 13:16:44.593|1030792151040|30064771072|0
157|84|App\Models\Web\Shop\Item|Punho de Demonite (DU)|33556397|805320959|4096|0|163840|1|NULL|NULL|2025-08-17 14:22:35.380|2025-08-17 14:22:35.380|1030792151040|30064771072|0
158|85|App\Models\Web\Shop\Item|Punho de Demonite (MA)|33556398|805321215|4096|0|163840|1|NULL|NULL|2025-08-18 09:01:44.400|2025-08-18 09:01:44.400|1030792151040|30064771072|0
159|86|App\Models\Web\Shop\Item|Punho de Demonite (MN)|33557111|805321215|4096|0|163840|1|NULL|NULL|2025-08-18 09:02:47.270|2025-08-18 09:02:47.270|1030792151040|30064771072|0
168|87|App\Models\Web\Shop\Item|Cartão de Presente (Bronze)|2364|100|0|0|0|1|NULL|NULL|2025-08-20 16:13:10.693|2025-08-20 16:13:10.693|0|0|0
169|88|App\Models\Web\Shop\Item|Cartão de Presente (Bronze)|2364|500|0|0|0|1|NULL|NULL|2025-08-20 16:14:08.337|2025-08-20 16:14:08.337|0|0|0
170|89|App\Models\Web\Shop\Item|Cartão de Presente (Prata)|2365|1000|0|0|0|1|NULL|NULL|2025-08-20 16:14:53.783|2025-08-20 16:14:53.783|0|0|0
171|90|App\Models\Web\Shop\Item|Cartão de Presente (Prata)|2365|5000|0|0|0|1|NULL|NULL|2025-08-20 16:16:43.267|2025-08-20 16:16:43.267|0|0|0
172|91|App\Models\Web\Shop\Item|Cartão de Presente (Ouro)|2366|10000|0|0|0|1|NULL|NULL|2025-08-20 16:18:14.893|2025-08-20 16:18:14.893|0|0|0
173|92|App\Models\Web\Shop\Item|Cartão de Presente (Ouro)|2366|50000|0|0|0|1|NULL|NULL|2025-08-20 16:19:01.080|2025-08-20 16:19:01.080|0|0|0
178|93|App\Models\Web\Shop\Item|Cornalina|33555377|0|4096|0|163840|1|NULL|NULL|2025-08-22 10:57:54.620|2025-08-22 10:57:54.620|0|0|0
40284|94|App\Models\Web\Shop\Item|Cartão de Moto Astral - QW7|33556579|805320695|4096|0|163840|9999|NULL|NULL|2025-10-08 10:17:44.773|2025-10-09 14:58:58.867|1030792151040|25769803776|0
40324|95|App\Models\Web\Shop\Item|Ticket Roleta da Sorte|101011100|0|0|0|0|1|NULL|2025-10-16 11:26:32.250|2025-10-16 11:26:17.150|2025-10-16 11:26:32.250|0|0|0
40325|96|App\Models\Web\Shop\Item|Ticket Roleta da Sorte|101011100|5|0|0|0|9999|NULL|2025-10-16 11:29:36.697|2025-10-16 11:27:39.710|2025-10-16 11:29:36.697|0|0|0
40326|97|App\Models\Web\Shop\Item|Ticket Roleta da Sorte|101011100|0|0|0|0|1|Vale um ticket para rolar a roleta da sorte.|2025-10-16 11:35:22.823|2025-10-16 11:32:32.783|2025-10-16 11:35:22.823|0|0|0
40327|98|App\Models\Web\Shop\Item|Ticket Roleta da Sorte|101011100|0|0|0|0|1|1x Ticket da Roleta da Sorte|NULL|2025-10-16 11:36:04.727|2025-10-16 11:36:04.727|0|0|0
DATA;
    }

    private function timestamp(?string $value): ?string
    {
        $normalized = $this->valueOrNull($value);

        return $normalized === null
            ? null
            : Carbon::parse($normalized)->format('Y-m-d H:i:s');
    }

    private function valueOrNull(?string $value, bool $preserveWhitespace = false): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        if ($trimmed === '' || strtoupper($trimmed) === 'NULL') {
            return null;
        }

        return $preserveWhitespace ? $value : $trimmed;
    }

    private function currentTimestamp(): string
    {
        return Carbon::now()->format('Y-m-d H:i:s');
    }
}
