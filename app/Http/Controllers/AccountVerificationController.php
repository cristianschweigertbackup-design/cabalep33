<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AccountVerificationController extends Controller
{
    public function verify(string $token)
    {
        $rec = DB::table('account_verifications')
            ->where('token', $token)
            ->first();

        if (!$rec) {
            return redirect()->route('player.login')->with('error', 'Link de verificação inválido.');
        }

        if ($rec->used_at) {
            return redirect()->route('player.login')->with('info', 'Conta já verificada.');
        }

        if (now()->greaterThan(Carbon::parse($rec->expires_at))) {
            return redirect()->route('player.login')->with('error', 'Link de verificação expirado.');
        }

        try {
            DB::connection('cabal')->update(
                'UPDATE [Account].[dbo].[cabal_auth_table] SET [AuthType]=1 WHERE [ID]=? AND [Email]=?',
                [$rec->user_id, $rec->email]
            );
        } catch (\Throwable $e) {
            return redirect()->route('player.login')->with('error', 'Falha ao ativar: '.$e->getMessage());
        }

        DB::table('account_verifications')->where('id', $rec->id)->update([
            'used_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('player.login')->with('success', 'Conta verificada com sucesso. Faça login.');
    }
}

