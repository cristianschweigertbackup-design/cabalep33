<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ativação de Conta</title>
  </head>
  <body style="margin:0;font-family:Segoe UI,Roboto,Arial,sans-serif;background:#0f1324;color:#e8e9f0;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#0f1324;padding:24px 0;">
      <tr>
        <td align="center">
          <table role="presentation" width="640" cellspacing="0" cellpadding="0" style="background:#121425;border:1px solid #22243a;border-radius:12px;padding:24px">
            <tr>
              <td align="center" style="padding-bottom:8px">
                <div style="font-size:18px;color:#7dd3fc;margin-bottom:4px;">{{ config('app.name') }}</div>
                <h1 style="margin:0 0 12px;font-size:24px;">Ative sua conta</h1>
              </td>
            </tr>
            <tr>
              <td style="font-size:14px;line-height:1.5;color:#a2a5b8;">
                <p style="margin:0 0 12px;">Olá, <strong style="color:#e8e9f0;">{{ $username }}</strong>!</p>
                <p style="margin:0 0 16px;">Sua conta foi criada e está aguardando confirmação. Para liberar o acesso, clique no botão abaixo:</p>
                <p style="margin:20px 0;" align="center">
                  <a href="{{ $url }}" style="display:inline-block;padding:12px 20px;border-radius:10px;background:linear-gradient(90deg,#3ba0ff,#6ee7b7);color:#0a0c16;text-decoration:none;font-weight:700;">Ativar Conta</a>
                </p>
                <p style="margin:0 0 8px;">Ou copie e cole este link no navegador:</p>
                <p style="margin:0 0 16px;word-break:break-all;color:#c8c9d4;">{{ $url }}</p>
                <p style="margin:0;color:#a2a5b8">Se você não solicitou este cadastro, desconsidere este e‑mail.</p>
              </td>
            </tr>
          </table>
          <div style="font-size:12px;color:#6b6e86;margin-top:10px;">&copy; {{ date('Y') }} {{ config('app.name') }}</div>
        </td>
      </tr>
    </table>
  </body>
  </html>

