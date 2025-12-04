<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class DonationCreditService
{
    private string $table;
    private string $connection;

    public function __construct(?string $connection = null, ?string $table = null)
    {
        $this->connection = $connection ?: config('donations.cash_connection', 'sqlsrv');
        $this->table = $table ?: config('donations.cash_table', 'CabalCash.dbo.CashAccount');
    }

    /**
     * Credita e-coin com segurança utilizando transações e parâmetros.
     */
    public function credit(int $accountId, int $amount): void
    {
        if ($amount <= 0) {
            throw new RuntimeException('Quantidade de e-coin inválida.');
        }

        DB::connection($this->connection)->transaction(function ($connection) use ($accountId, $amount) {
            $row = $connection->table($this->table)
                ->lockForUpdate()
                ->where('AccountId', $accountId)
                ->first(['AccountId']);

            if (!$row) {
                throw new RuntimeException('Conta de cash não encontrada para crédito.');
            }

            $connection->table($this->table)
                ->where('AccountId', $accountId)
                ->increment('Cash', $amount);

            $connection->table($this->table)
                ->where('AccountId', $accountId)
                ->update(['UpdateDateTime' => now()]);
        });
    }
}
