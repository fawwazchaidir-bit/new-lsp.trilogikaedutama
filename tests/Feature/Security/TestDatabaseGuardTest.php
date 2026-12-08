<?php

it('menjalankan test di SQLite memori, bukan database dari .env', function () {
    expect(config('database.default'))->toBe('sqlite')
        ->and(config('database.connections.sqlite.database'))->toBe(':memory:')
        ->and(app()->environment())->toBe('testing')
        ->and((bool) config('midtrans.isProduction'))->toBeFalse();
});
