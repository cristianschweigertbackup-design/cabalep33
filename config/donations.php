<?php

return [
    'cash_connection' => env('CABAL_CASH_CONNECTION', 'sqlsrv'),
    'cash_table' => env('CABAL_CASH_TABLE', 'CabalCash.dbo.CashAccount'),
];
