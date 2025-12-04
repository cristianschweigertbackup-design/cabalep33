<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\AccountVerificationMail;

class PlayerRegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'id' => ['required','string','max:32','regex:/^[A-Za-z0-9_]+$/'],
            'password' => ['required','string','min:6','max:32','confirmed'],
            'email' => ['required','email','max:200'],
            'name' => ['required','string','max:150'],
            'refercode' => ['nullable','string','max:50'],
        ], [
            'id.regex' => 'Use apenas letras, números e _ no usuário.'
        ]);

        $userkey = bin2hex(random_bytes(8));
        $ip = $request->ip();

        try {
            $rows = DB::connection('cabal')->select(
                'EXEC dbo.cabal_tool_registerAccount ?, ?, ?, ?, ?, ?, ?',
                [
                    $data['id'],
                    $data['password'],
                    $data['email'],
                    $data['name'],
                    $userkey,
                    $data['refercode'] ?? '',
                    $ip,
                ]
            );
        } catch (\Throwable $e) {
            return back()->withInput($request->except('password','password_confirmation'))
                ->with('error', 'Erro ao registrar: '.$e->getMessage());
        }

        $ret = (array)($rows[0] ?? []);
        $code = (int)($ret['ReturnCode'] ?? $ret['returncode'] ?? -1);

        if ($code === 0) {
            // Forçar bloqueio até verificação
            try {
                DB::connection('cabal')->update(
                    'UPDATE [Account].[dbo].[cabal_auth_table] SET [AuthType]=2 WHERE [ID]=? AND [Email]=?;',
                    [$data['id'], $data['email']]
                );
            } catch (\Throwable $e) {
                // prossegue mesmo assim, mas informa que precisa verificar
            }

            // Criar token e enviar e-mail
            $token = bin2hex(random_bytes(24));
            DB::table('account_verifications')->insert([
                'user_id' => $data['id'],
                'email' => $data['email'],
                'token' => $token,
                'expires_at' => now()->addDays(2),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $url = route('verify.account', ['token' => $token]);
            try {
                Mail::to([$data['email'] => $data['name']])->send(new AccountVerificationMail($data['name'], $url));
            } catch (\Throwable $e) {
                // Em dev, mailer pode estar em log; tudo bem
            }

            return redirect()->route('player.login')->with('success', 'Conta criada. Verifique seu e-mail para ativar (AuthType=2).');
        }
        if ($code === 1) {
            return back()->withInput($request->except('password','password_confirmation'))
                ->with('error', 'ID de usuário já existe.');
        }
        if ($code === 2) {
            return back()->withInput($request->except('password','password_confirmation'))
                ->with('error', 'E-mail já está em uso.');
        }
        if ($code === 3) {
            return back()->withInput($request->except('password','password_confirmation'))
                ->with('error', 'Este IP já possui registro.');
        }

        $msg = $ret['ErrorMessage'] ?? 'Falha ao registrar (código '.$code.').';
        return back()->withInput($request->except('password','password_confirmation'))
            ->with('error', $msg);
    }
}
