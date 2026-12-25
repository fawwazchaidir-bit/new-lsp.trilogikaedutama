<?php

use App\Livewire\Asesmen\AsesmenForm;
use App\Models\Asesmen;
use App\Models\DataSertifikasi;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

// Seluruh data di file ini rekaan (CONTOH).

function asesmenContoh(): Asesmen
{
    $user = peserta();
    $skema = skema();
    DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => $skema->id, 'tujuan' => 'x', 'status' => 'diterima']);

    return Asesmen::create(['user_id' => $user->id, 'schema_id' => $skema->id, 'tgl_asesi_setuju' => now()]);
}

it('membuat peran super-admin, admin, asesor, dan guest secara idempoten', function () {
    (new RoleSeeder)->run();
    (new RoleSeeder)->run();

    expect(Role::pluck('name')->sort()->values()->all())->toBe(['admin', 'asesor', 'guest', 'super-admin']);
});

it('menghapus peran co-admin tanpa menghapus akunnya', function () {
    Role::findOrCreate('co-admin');
    $user = peserta('co-admin');

    (require database_path('migrations/2026_12_10_110000_sync_application_roles.php'))->up();

    expect(Role::where('name', 'co-admin')->exists())->toBeFalse()
        ->and($user->fresh())->not->toBeNull()
        ->and($user->fresh()->getRoleNames()->all())->toBe([]);
});

it('membolehkan asesor, admin, dan super-admin me-review APL-02 dan mengisi FR.IA', function (string $peran) {
    $asesmen = asesmenContoh();
    $this->actingAs(peserta($peran));

    $this->get('/admin/apl-02')->assertOk();
    $this->get("/admin/apl-02/{$asesmen->id}")->assertOk();
    $this->get("/admin/asesmen/{$asesmen->id}/fr-ia-01")->assertOk();
    $this->get("/admin/asesmen/{$asesmen->id}/fr-ia-03")->assertOk();
    $this->patch("/admin/apl-02/{$asesmen->id}", ['hasil_asesmen' => 'kompeten', 'catatan_asesor' => 'CONTOH', 'sidik' => $asesmen->fresh()->sidikReview()])
        ->assertSessionHas('success');
    expect($asesmen->fresh()->hasil_asesmen)->toBe('kompeten');

    Livewire::test(AsesmenForm::class, ['asesmen_id' => $asesmen->id])->assertOk();
})->with(['asesor', 'admin', 'super-admin']);

it('menolak peserta di review APL-02 dan FR.IA', function () {
    $asesmen = asesmenContoh();
    $this->actingAs(peserta());

    $this->get('/admin/apl-02')->assertForbidden();
    $this->patch("/admin/apl-02/{$asesmen->id}", ['hasil_asesmen' => 'kompeten'])->assertForbidden();
    $this->post("/admin/asesmen/{$asesmen->id}/fr-ia-01", [])->assertForbidden();
});

it('menolak asesor di menu admin lain', function (string $url) {
    $this->actingAs(peserta('asesor'))->get($url)->assertForbidden();
})->with(['/admin/data-sertifikasi', '/admin/schema', '/admin/user', '/admin/pesan-program', '/admin/program']);

it('memberi super-admin semua akses admin', function (string $url) {
    $this->actingAs(peserta('super-admin'))->get($url)->assertOk();
})->with(['/admin/data-sertifikasi', '/admin/schema', '/admin/user', '/admin/pesan-program']);

it('menampilkan menu sesuai peran', function () {
    $this->actingAs(peserta('asesor'))->get('/dashboard')
        ->assertOk()->assertSee('Review APL 02')->assertDontSee('Manajemen User');
    $this->actingAs(peserta('super-admin'))->get('/dashboard')->assertSee('Manajemen User');
});

it('hanya membolehkan super-admin membuat, mengubah role, dan menghapus akun', function () {
    $admin = peserta('admin');
    $orang = peserta();
    $this->actingAs($admin);

    $this->post('/admin/user', ['name' => 'x', 'email' => 'baru@example.com', 'password' => 'sandi-contoh-1', 'role' => 'asesor'])->assertForbidden();
    $this->put("/admin/user/{$orang->id}", ['role' => 'admin'])->assertForbidden();
    $this->delete("/admin/user/{$orang->id}")->assertForbidden();
    // Admin boleh menyunting nama dan email akun peserta, tidak akun pengelola.
    $this->put("/admin/user/{$orang->id}", ['name' => 'Nama Baru', 'email' => $orang->email])->assertSessionHas('success');
    $this->put("/admin/user/{$admin->id}", ['name' => 'x', 'email' => $admin->email])->assertForbidden();
    $this->getJson("/admin/user/{$orang->id}/edit")->assertOk()->assertJsonPath('data.can_change_role', false);
    expect($orang->fresh()->name)->toBe('Nama Baru')->and($orang->fresh()->hasRole('guest'))->toBeTrue();
});

it('membolehkan super-admin mengelola akun, kecuali role dan penghapusan dirinya sendiri', function () {
    Role::findOrCreate('asesor');
    $super = peserta('super-admin');
    $orang = peserta();
    $this->actingAs($super);

    $this->post('/admin/user', ['name' => 'Asesor CONTOH', 'email' => 'asesor.baru@example.com', 'password' => 'sandi-contoh-1', 'role' => 'asesor'])
        ->assertSessionHasNoErrors();
    $baru = User::where('email', 'asesor.baru@example.com')->sole();
    expect($baru->hasRole('asesor'))->toBeTrue()->and(Hash::check('sandi-contoh-1', $baru->password))->toBeTrue();

    $this->put("/admin/user/{$orang->id}", ['role' => 'asesor'])->assertSessionHas('success');
    expect($orang->fresh()->getRoleNames()->all())->toBe(['asesor']);
    $this->put("/admin/user/{$orang->id}", ['role' => 'dewa'])->assertSessionHasErrors('role');

    $this->put("/admin/user/{$super->id}", ['role' => 'admin'])->assertForbidden();
    $this->delete("/admin/user/{$super->id}")->assertForbidden();
    $this->delete("/admin/user/{$orang->id}")->assertStatus(303);
    expect(User::find($orang->id))->toBeNull()->and($super->fresh()->hasRole('super-admin'))->toBeTrue();
});

it('menjadikan akun yang ada sebagai super-admin lewat perintah', function () {
    $admin = peserta('admin');

    $this->withoutMockingConsoleOutput();
    expect(Artisan::call('users:make-super-admin', ['email' => $admin->email]))->toBe(0)
        ->and($admin->fresh()->getRoleNames()->all())->toBe(['super-admin'])
        ->and(Artisan::call('users:make-super-admin', ['email' => 'tidak-ada@example.com']))->toBe(1);
});

it('memperbaiki relasi skema pada model User dan Schema', function () {
    $user = peserta();
    $skema = skema();
    DataSertifikasi::create(['user_id' => $user->id, 'schema_id' => $skema->id, 'tujuan' => 'x', 'status' => 'daftar']);

    expect($user->schemas()->pluck('schemas.id')->all())->toBe([$skema->id])
        ->and($skema->users()->pluck('users.id')->all())->toBe([$user->id]);
});
