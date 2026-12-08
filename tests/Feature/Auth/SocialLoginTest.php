<?php

it('hanya menerima penyedia login yang didukung', function () {
    $this->get('/auth/facebook')->assertNotFound();
    $this->get('/auth/tidak-ada/callback')->assertNotFound();
});

it('mengalihkan ke penyedia yang didukung', function (string $penyedia, string $host) {
    config(["services.{$penyedia}" => [
        'client_id' => 'client-contoh',
        'client_secret' => 'secret-contoh',
        'redirect' => "http://localhost/auth/{$penyedia}/callback",
    ]]);

    $response = $this->get("/auth/{$penyedia}");

    $response->assertRedirect();
    expect(parse_url($response->headers->get('Location'), PHP_URL_HOST))->toBe($host);
})->with([
    ['google', 'accounts.google.com'],
    ['github', 'github.com'],
]);
