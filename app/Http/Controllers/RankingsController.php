<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RankingsController extends Controller
{
    public function index(Request $request)
    {
        // Grupos de ranking (apenas "jogador" implementado agora)
        $groups = [
            'jogador' => 'Jogador',
            'guerra' => 'Guerra de Missão',
            'guilda' => 'Guilda',
            'asa' => 'Força da Asa',
            'memorial' => 'Arma Memorial',
        ];

        $group = $request->query('group', 'jogador');
        if (! array_key_exists($group, $groups)) { $group = 'jogador'; }

        // Métricas do grupo jogador
        $metrics = [
            'level' => 'Nível',
            'poder' => 'Poder de Combate',
            'alz'   => 'Alz',
            'wexp'  => 'WEXP',
            'tempo' => 'Tempo de Jogo',
        ];
        $metric = $request->query('metric', 'level');
        if (! array_key_exists($metric, $metrics)) { $metric = 'level'; }

        // Coleta dados
        $rows = $this->rankJogador($metric);

        return view('rankings', [
            'groups' => $groups,
            'activeGroup' => $group,
            'metrics' => $metrics,
            'activeMetric' => $metric,
            'rows' => $rows,
        ]);
    }

    protected function rankJogador(string $metric)
    {
        // Base de personagens
        $base = "SELECT TOP 100 c.[CharacterIdx], c.[Name], c.[LEV], c.[EXP], c.[Style], c.[Nation], c.[PlayTime], c.[Alz], c.[Reputation]
                 FROM [Server01].[dbo].[cabal_character_table] c
                 WHERE c.[Login] IN (0,1)";

        if ($metric === 'poder') {
            $sql = "SELECT TOP 100 c.[CharacterIdx], c.[Name], c.[LEV], c.[Style], c.[Nation], c.[PlayTime], c.[Alz], c.[Reputation],
                        ISNULL(p.[AttackPoint],0)+ISNULL(p.[DefencePoint],0)+ISNULL(p.[PVEAttackPoint],0)+ISNULL(p.[PVEDefencePoint],0)+ISNULL(p.[PVPAttackPoint],0)+ISNULL(p.[PVPDefencePoint],0) AS Metric
                    FROM [Server01].[dbo].[cabal_character_table] c
                    LEFT JOIN [Server01].[dbo].[cabal_combat_params_table] p ON p.[CharacterIdx]=c.[CharacterIdx]
                    WHERE c.[Login] IN (0,1)
                    ORDER BY Metric DESC, c.[LEV] DESC";
        } elseif ($metric === 'alz') {
            $sql = $base." ORDER BY c.[Alz] DESC, c.[LEV] DESC";
        } elseif ($metric === 'wexp') {
            // Sem coluna WEXP na tabela listada — usando Reputation como aproximação
            $sql = $base." ORDER BY c.[Reputation] DESC, c.[LEV] DESC";
        } elseif ($metric === 'tempo') {
            $sql = $base." ORDER BY c.[PlayTime] DESC, c.[LEV] DESC";
        } else { // level
            $sql = $base." ORDER BY c.[LEV] DESC, c.[EXP] DESC, c.[CharacterIdx] ASC";
        }

        $rows = collect(\DB::connection('cabal')->select($sql));

        return $rows->values()->map(function($r, $i) use ($metric){
            $class = $this->mapClass((int)($r->Style ?? 0));
            $power = property_exists($r,'Metric') ? (int)($r->Metric ?? 0) : null;
            $alz = (int)($r->Alz ?? 0);
            $wexp = (int)($r->Reputation ?? 0);
            $tempo = (int)($r->PlayTime ?? 0);
            return [
                'rank' => $i+1,
                'name' => (string) $r->Name,
                'guild' => '-',
                'class' => $class,
                'level' => (int) $r->LEV,
                'power' => $power,
                'alz' => $alz,
                'wexp' => $wexp,
                'tempo' => $this->formatDuration($tempo),
                'highlight' => $metric,
            ];
        });
    }

    protected function mapClass(int $style): string
    {
        // Dedução básica do código de classe a partir do Style base (4 bits menos significativos)
        $base = $style & 0x0F;
        $map = [
            1 => 'WA', 2 => 'BL', 3 => 'WI', 4 => 'FA', 5 => 'FS', 6 => 'FB', 7 => 'GL', 8 => 'FG', 9 => 'DM',
        ];
        return $map[$base] ?? '—';
    }

    protected function formatDuration(int $minutes): string
    {
        // PlayTime costuma ser em minutos. Ajuste se necessário para segundos.
        $m = max(0, $minutes);
        $days = intdiv($m, 60*24); $m -= $days*60*24;
        $hours = intdiv($m, 60); $m -= $hours*60;
        $mins = $m;
        return sprintf('%dd %dh %dm', $days, $hours, $mins);
    }
}
