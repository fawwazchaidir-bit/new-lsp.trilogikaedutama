<?php

use App\Models\User;
use App\Models\UserData;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

function penggunaBerperan(string $peran): User
{
    Role::findOrCreate($peran);
    $user = User::factory()->create();
    $user->assignRole($peran);

    return $user;
}

/** Data URL berisi PNG 2x2 sungguhan. */
function tandaTanganContoh(string $mime = 'image/png'): string
{
    $gambar = imagecreatetruecolor(2, 2);
    ob_start();
    imagepng($gambar);

    return "data:{$mime};base64,".base64_encode(ob_get_clean());
}

beforeEach(function () {
    Storage::fake('public');
});

it('tidak menyimpan file .php dari data URL image/php', function () {
    $isi = 'data:image/php;base64,'.base64_encode('<?php echo "CONTOH";');

    $this->actingAs(penggunaBerperan('admin'))
        ->post('/admin/my-profile/signature', ['signature' => $isi])
        ->assertSessionHasErrors('signature');

    expect(Storage::disk('public')->allFiles())->toBe([]);
});

it('mengabaikan MIME klien dan membuang muatan yang menumpang di gambar', function () {
    $png = base64_decode(substr(tandaTanganContoh(), strlen('data:image/png;base64,')));
    $isi = 'data:image/php;base64,'.base64_encode($png.'<?php echo "CONTOH";');

    $this->actingAs(penggunaBerperan('admin'))
        ->post('/admin/my-profile/signature', ['signature' => $isi])
        ->assertSessionHasNoErrors();

    $file = Storage::disk('public')->allFiles('signatures');
    expect($file)->toHaveCount(1)
        ->and($file[0])->toEndWith('.png')
        ->and(Storage::disk('public')->get($file[0]))->toStartWith("\x89PNG")
        ->not->toContain('<?php');
});

it('menolak isian yang bukan data URL', function (string $isi) {
    $this->actingAs(penggunaBerperan('admin'))
        ->post('/admin/my-profile/signature', ['signature' => $isi])
        ->assertSessionHasErrors('signature');
})->with(['bukan-data-url', 'data:image/png;base64,!!!', 'data:image/svg+xml;base64,PHN2Zy8+']);

it('menyimpan tanda tangan asesor yang belum punya data diri dan mengganti yang lama', function () {
    $asesor = penggunaBerperan('asesor');

    $this->actingAs($asesor)->post('/admin/my-profile/signature', ['signature' => tandaTanganContoh()])
        ->assertSessionHas('success_signature');
    $lama = UserData::where('user_id', $asesor->id)->sole()->signature_path;

    $this->actingAs($asesor->fresh())->post('/admin/my-profile/signature', ['signature' => tandaTanganContoh()]);

    Storage::disk('public')->assertMissing($lama);
    Storage::disk('public')->assertExists(UserData::where('user_id', $asesor->id)->sole()->signature_path);
});

it('menolak peran lain di rute tanda tangan admin', function () {
    $this->actingAs(penggunaBerperan('guest'))
        ->post('/admin/my-profile/signature', ['signature' => tandaTanganContoh()])
        ->assertForbidden();
});

it('menolak logo partner SVG', function () {
    $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

    $this->actingAs(penggunaBerperan('admin'))
        ->post('/admin/partner', ['title' => 'CONTOH', 'slug' => 'contoh', 'content' => 'Isi', 'image' => $svg])
        ->assertSessionHasErrors('image');

    expect(Storage::disk('public')->allFiles())->toBe([]);
});

it('tidak memakai nama file kiriman klien untuk gambar admin', function () {
    $this->actingAs(penggunaBerperan('admin'))->post('/admin/portofolio', [
        'title' => 'CONTOH',
        'content' => 'Isi',
        'image' => UploadedFile::fake()->image('nama-dari-klien.shtml.png'),
    ]);

    $nama = App\Models\Portofolio::sole()->image;
    @unlink(public_path('image/portofolio/'.$nama));

    expect($nama)->not->toContain('nama-dari-klien')->toEndWith('.png');
});
