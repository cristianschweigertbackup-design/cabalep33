<?php

return [
    'cash_connection' => env('STORE_CASH_CONNECTION', env('CABAL_CASH_CONNECTION', 'sqlsrv')),
    'cash_table' => env('STORE_CASH_TABLE', env('CABAL_CASH_TABLE', 'CabalCash.dbo.CashAccount')),
    'cash_tran_table' => env('STORE_CASH_TRAN_TABLE', 'CabalCash.dbo.CashTran'),
    'delivery_procedure' => env('STORE_DELIVERY_PROCEDURE', '[CabalCash].[dbo].[up_AddMyCashItemByItem]'),
    'delivery_memo' => env('STORE_DELIVERY_MEMO', '0'),
    'default_server_idx' => (int) env('STORE_DEFAULT_SERVER_IDX', 1),
    'default_price' => (int) env('STORE_DEFAULT_PRICE', 0),
];
