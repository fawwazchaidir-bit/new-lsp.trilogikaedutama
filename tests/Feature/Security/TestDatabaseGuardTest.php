<?php

it('menjalankan test di SQLite memori, bukan database dari .env', function () {
    expect(config('database.default'))->toBe('sqlite')
        ->and(config('database.connections.sqlite.database'))->toBe(':memory:')
        ->and(app()->environment())->toBe('testing')
        ->and(config('midtrans.is_production'))->toBeFalse()
        ->and(config('midtrans.server_key'))->toBe('SB-Mid-server-CONTOH');
});
