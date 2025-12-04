<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlayerAuthController extends Controller
{
    public function showLoginForm()
    {
        if (session()->has('player')) {
            return redirect()->route('player.account');
        }

        return redirect()
            ->route('home')
            ->with('showLoginModal', true);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'ID' => ['required', 'string'],
            'Password' => ['required', 'string'],
        ]);

        // Build safe function name (letters, numbers, underscore, dot)
        $fn = preg_replace('/[^A-Za-z0-9_\.]/', '', (string) env('CABAL_PWD_COMPARE_FUNCTION', 'PWDCOMPARE'));
        if ($fn === '') {
            $fn = 'PWDCOMPARE';
        }

        // Try to authenticate via Cabal account DB
        $sql = "SELECT TOP 1 [UserNum],[ID],[LoginTime],[LogoutTime],[AuthType],[PlayTime],[LastIp],[email],[UserName]
                FROM [Account].[dbo].[cabal_auth_table]
                WHERE [ID] = ? AND $fn(?, [Password]) = 1 AND [AuthType] = 1";

        $row = null;
        try {
            $row = DB::connection('cabal')->selectOne($sql, [$data['ID'], $data['Password']]);
        } catch (\Throwable $e) {
            return back()
                ->withErrors(['ID' => 'Erro ao autenticar: '.$e->getMessage()])
                ->with('showLoginModal', true)
                ->onlyInput('ID');
        }

        if (!$row) {
            // Checa se a senha confere mas a conta nao esta ativa
            try {
                $check = DB::connection('cabal')->selectOne(
                    "SELECT TOP 1 [AuthType] FROM [Account].[dbo].[cabal_auth_table] WHERE [ID]=? AND $fn(?, [Password])=1",
                    [$data['ID'], $data['Password']]
                );
            } catch (\Throwable $e) {
                $check = null;
            }

            if ($check && (int) ($check->AuthType ?? 0) !== 1) {
                return back()
                    ->withErrors(['ID' => 'Conta pendente de verificacao. Verifique seu e-mail.'])
                    ->with('showLoginModal', true)
                    ->onlyInput('ID');
            }

            return back()
                ->withErrors(['ID' => 'Usuario ou senha invalidos.'])
                ->with('showLoginModal', true)
                ->onlyInput('ID');
        }

        // Update login metadata (opcional)
        try {
            DB::connection('cabal')->update(
                "UPDATE [Account].[dbo].[cabal_auth_table] SET [LoginTime]=GETDATE(), [LastIp]=? , [LoginCounter]=ISNULL([LoginCounter],0)+1 WHERE [ID]=?",
                [$request->ip(), $data['ID']]
            );
        } catch (\Throwable $e) {
            // Ignore metadata failures
        }

        // Save minimal session profile
        $request->session()->put('player', [
            'UserNum' => $row->UserNum ?? null,
            'ID' => $row->ID ?? $data['ID'],
            'email' => $row->email ?? null,
            'UserName' => $row->UserName ?? null,
        ]);

        return redirect()
            ->intended(route('player.account'))
            ->with('success', 'Login efetuado com sucesso.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('info', 'Voce saiu da sua conta.');
    }
}
