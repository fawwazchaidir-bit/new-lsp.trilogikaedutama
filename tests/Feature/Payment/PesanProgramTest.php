<?php

use App\Exports\PesanProgramExport;
use App\Models\PesanProgram;
use App\Models\Program;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use Midtrans\MT_Tests;
use Spatie\Permission\Models\Role;

// Seluruh data di file ini rekaan (CONTOH).

function programBayar(array $atribut = []): Program
{
    return Program::create(array_merge([
        'title' => 'Program CONTOH '.uniqid(),
        'content' => 'Isi',
        'status' => 'active',
        'harga' => 1500000,
        'harga_dp' => 500000,
    ], $atribut));
}

function formulirDaftar(Program $program, array $ubah = []): array
{
    return array_merge([
        'nama' => 'Peserta CONTOH',
        'email' => 'contoh@example.com',
        'no_hp' => '080000000000',
        'tempat_lahir' => 'Kota CONTOH',
        'tgl_lahir' => '2000-01-01',
        'jenis_kelamin' => 'Perempuan',
        'profesi' => 'CONTOH',
        'instansi' => 'CONTOH',
        'alamat_ktp' => 'Alamat CONTOH',
        'alamat_domisili' => 'Alamat CONTOH',
        'pendidikan' => 'S1',
        'nama_sekolah' => 'CONTOH',
        'id_program' => $program->id,
        'harga' => 'FULL',
    ], $ubah);
}

function adminPesanan(): User
{
    Role::findOrCreate('admin');
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    return $admin;
}

it('membuat pesanan dengan nominal bulat sesuai pilihan', function (string $pilihan, float $dp, int $harga, string $status) {
    MT_Tests::$stubHttpResponse = '{"token":"token-contoh"}';
    $program = programBayar(['harga_dp' => $dp]);

    $this->post('/pesan-program/store', formulirDaftar($program, ['harga' => $pilihan]))->assertRedirect();

    $pesanan = PesanProgram::sole();
    expect((int) $pesanan->harga)->toBe($harga)
        ->and($pesanan->status)->toBe($status)
        ->and($pesanan->snap_token)->toBe('token-contoh')
        ->and($pesanan->order_id)->toBe($pesanan->uuid)
        ->and(MT_Tests::$lastHttpRequest['data_hash']['transaction_details']['gross_amount'])->toBe($harga);
})->with([
    'penuh' => ['FULL', 500000, 1500000, 'process_full'],
    'DP' => ['DP', 500000, 500000, 'process_dp'],
    'program tanpa DP' => ['DP', 100, 1500000, 'process_full'],
]);

it('menolak program yang tidak ada atau tidak aktif', function () {
    $nonaktif = programBayar(['status' => 'inactive']);

    $this->post('/pesan-program/store', formulirDaftar($nonaktif))->assertSessionHasErrors('id_program');
    $this->post('/pesan-program/store', formulirDaftar($nonaktif, ['id_program' => 9999]))->assertSessionHasErrors('id_program');

    expect(PesanProgram::count())->toBe(0);
});

it('menjawab 404 untuk tautan, pesanan, program, dan artikel yang tidak ada', function (string $url) {
    $this->get($url)->assertNotFound();
})->with(['/daftar/tidak-ada', '/pay-program/tidak-ada', '/program/tidak-ada', '/article/tidak-ada']);

it('membatasi formulir publik', function () {
    foreach (range(1, 20) as $i) {
        $this->post('/pesan-program/store', [])->assertStatus(302);
    }

    $this->post('/pesan-program/store', [])->assertStatus(429);
});

it('hanya menerima status yang dikenal dari admin', function () {
    $pesanan = PesanProgram::create(['status' => 'process_full'] + collect(formulirDaftar(programBayar()))->except('harga')->all());
    $this->actingAs(adminPesanan());

    $this->patchJson("/admin/pesan-program/update-status/{$pesanan->id}", ['status' => 'lunas-banget'])->assertStatus(422);
    $this->patch("/admin/pesan-program/{$pesanan->id}", ['status' => 'bebas'])->assertSessionHasErrors('status');
    expect($pesanan->fresh()->status)->toBe('process_full');

    $this->patchJson("/admin/pesan-program/update-status/{$pesanan->id}", ['status' => 'paid_full'])->assertOk();
    expect($pesanan->fresh()->status)->toBe('paid_full');

    $this->delete("/admin/pesan-program/{$pesanan->id}")
        ->assertStatus(303)
        ->assertRedirect(route('pesan-program.index'));
    $this->assertSoftDeleted($pesanan);
});

it('memvalidasi rentang tanggal ekspor', function () {
    $this->actingAs(adminPesanan());

    $this->post('/admin/pesan-program/export', [])->assertSessionHasErrors(['start_date', 'end_date']);
    $this->post('/admin/pesan-program/export', ['start_date' => '2026-12-09', 'end_date' => '2026-12-01'])
        ->assertSessionHasErrors('end_date');

    Excel::fake();
    $this->post('/admin/pesan-program/export', ['start_date' => '2026-12-01', 'end_date' => '2026-12-09'])->assertOk();
    Excel::assertDownloaded('pesan_program2026-12-01_2026-12-09.xlsx');
});

it('menulis isian peserta sebagai teks, bukan rumus, di file ekspor', function () {
    PesanProgram::create(['nama' => '=1+1', 'status' => 'pending'] + collect(formulirDaftar(programBayar()))->except(['harga', 'nama'])->all());

    $isi = Excel::raw(new PesanProgramExport(now()->toDateString(), now()->toDateString()), Maatwebsite\Excel\Excel::XLSX);
    $file = tempnam(sys_get_temp_dir(), 'xlsx');
    file_put_contents($file, $isi);
    $sheet = PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx')->load($file)->getActiveSheet();
    unlink($file);

    expect($sheet->getCell('A2')->getDataType())->toBe('s')
        ->and($sheet->getCell('A2')->getValue())->toBe('=1+1')
        ->and($sheet->getCell('J2')->getValue())->toBe('S1');
});

it('membuka halaman pesanan di admin tanpa order_id', function () {
    $pesanan = PesanProgram::create(['status' => 'pending'] + collect(formulirDaftar(programBayar()))->except('harga')->all());

    $this->actingAs(adminPesanan())->get("/admin/pesan-program/{$pesanan->id}")->assertOk();
    $this->get("/admin/pesan-program/{$pesanan->id}/edit")->assertOk();

    expect(MT_Tests::$lastHttpRequest)->toBeNull();
});
