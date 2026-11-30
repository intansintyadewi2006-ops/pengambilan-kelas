<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KrsTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_ditolak_mengakses_halaman_admin(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_aturan_ambil_batal_kuota_dan_bentrok_krs(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $user1 = User::factory()->create(['role' => 'mahasiswa']);
        $mhs1 = Mahasiswa::create([
            'user_id' => $user1->id, 'nim' => '2405541123',
            'nama' => 'Intan', 'prodi' => 'Teknik Elektro', 'angkatan' => 2024,
        ]);

        $user2 = User::factory()->create(['role' => 'mahasiswa']);
        $mhs2 = Mahasiswa::create([
            'user_id' => $user2->id, 'nim' => '2405541124',
            'nama' => 'Arya', 'prodi' => 'Teknik Elektro', 'angkatan' => 2024,
        ]);

        $dosen = Dosen::create(['nidn' => '00112233', 'nama' => 'Dosen Uji']);
        $mk1 = MataKuliah::create(['kode' => 'TE501', 'nama' => 'Pemrograman Internet', 'sks' => 3, 'semester' => 5]);
        $mk2 = MataKuliah::create(['kode' => 'TE502', 'nama' => 'Jaringan Komputer', 'sks' => 3, 'semester' => 5]);
        $mk3 = MataKuliah::create(['kode' => 'TE503', 'nama' => 'Sistem Tertanam', 'sks' => 3, 'semester' => 5]);

        // Kelas A (Kuota 1, Senin 08:00-10:00)
        $kelasA = Kelas::create([
            'mata_kuliah_id' => $mk1->id, 'dosen_id' => $dosen->id, 'kode_kelas' => 'A',
            'hari' => 'Senin', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00',
            'ruang' => 'Lab 1', 'kuota' => 1,
        ]);

        // Kelas B dari MK yang sama (Selasa 08:00-10:00 -> untuk uji mata kuliah ganda)
        $kelasB = Kelas::create([
            'mata_kuliah_id' => $mk1->id, 'dosen_id' => $dosen->id, 'kode_kelas' => 'B',
            'hari' => 'Selasa', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00',
            'ruang' => 'Lab 1', 'kuota' => 5,
        ]);

        // Kelas Bentrok (Senin 09:00-11:00)
        $kelasBentrok = Kelas::create([
            'mata_kuliah_id' => $mk2->id, 'dosen_id' => $dosen->id, 'kode_kelas' => 'A',
            'hari' => 'Senin', 'jam_mulai' => '09:00:00', 'jam_selesai' => '11:00:00',
            'ruang' => 'R.201', 'kuota' => 5,
        ]);

        // Kelas Berimpitan (Senin 10:00-12:00 -> bukan bentrok)
        $kelasBerimpitan = Kelas::create([
            'mata_kuliah_id' => $mk3->id, 'dosen_id' => $dosen->id, 'kode_kelas' => 'A',
            'hari' => 'Senin', 'jam_mulai' => '10:00:00', 'jam_selesai' => '12:00:00',
            'ruang' => 'R.202', 'kuota' => 5,
        ]);

        // 1. Mahasiswa 1 ambil Kelas A -> Berhasil
        $this->actingAs($user1)->post("/mahasiswa/kelas/{$kelasA->id}/ambil")->assertSessionHas('success');

        // 2. Mahasiswa 2 ambil Kelas A (sudah penuh 1/1) -> Ditolak
        $this->actingAs($user2)->post("/mahasiswa/kelas/{$kelasA->id}/ambil")->assertSessionHas('error');

        // 3. Mahasiswa 1 ambil Kelas B (mata kuliah sama) -> Ditolak
        $this->actingAs($user1)->post("/mahasiswa/kelas/{$kelasB->id}/ambil")->assertSessionHas('error');

        // 4. Mahasiswa 1 ambil Kelas Bentrok -> Ditolak
        $this->actingAs($user1)->post("/mahasiswa/kelas/{$kelasBentrok->id}/ambil")->assertSessionHas('error');

        // 5. Mahasiswa 1 ambil Kelas Berimpitan -> Berhasil
        $this->actingAs($user1)->post("/mahasiswa/kelas/{$kelasBerimpitan->id}/ambil")->assertSessionHas('success');

        // 6. Admin hapus Kelas A saat masih ada peserta aktif -> Ditolak
        $this->actingAs($admin)->delete("/admin/kelas/{$kelasA->id}")->assertSessionHas('error');

        // 7. Mahasiswa 1 batal Kelas A -> Status menjadi 'batal', slot kembali kosong
        $this->actingAs($user1)->post("/mahasiswa/kelas/{$kelasA->id}/batal")->assertSessionHas('success');
        $this->assertDatabaseHas('krs', [
            'mahasiswa_id' => $mhs1->id,
            'kelas_id' => $kelasA->id,
            'status' => 'batal',
        ]);

        // 8. Mahasiswa 2 kini bisa mengambil Kelas A karena slot sudah tersedia kembali
        $this->actingAs($user2)->post("/mahasiswa/kelas/{$kelasA->id}/ambil")->assertSessionHas('success');
    }

    public function test_admin_ditolak_mengubah_kuota_lebih_kecil_dari_peserta_aktif(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $dosen = Dosen::create(['nidn' => '00112244', 'nama' => 'Dosen Uji 2']);
        $mk = MataKuliah::create(['kode' => 'TE504', 'nama' => 'Kecerdasan Buatan', 'sks' => 3, 'semester' => 5]);

        $kelas = Kelas::create([
            'mata_kuliah_id' => $mk->id, 'dosen_id' => $dosen->id, 'kode_kelas' => 'A',
            'hari' => 'Rabu', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00',
            'ruang' => 'R.203', 'kuota' => 2,
        ]);

        // Isi 2 peserta aktif
        for ($i = 1; $i <= 2; $i++) {
            $u = User::factory()->create(['role' => 'mahasiswa']);
            $m = Mahasiswa::create([
                'user_id' => $u->id, 'nim' => "240554110{$i}",
                'nama' => "Mhs {$i}", 'prodi' => 'Teknik Elektro', 'angkatan' => 2024,
            ]);
            Krs::create(['mahasiswa_id' => $m->id, 'kelas_id' => $kelas->id, 'status' => 'aktif']);
        }

        // Coba ubah kuota menjadi 1 (lebih kecil dari 2 peserta aktif) -> Ditolak
        $this->actingAs($admin)->put("/admin/kelas/{$kelas->id}", [
            'mata_kuliah_id' => $mk->id,
            'dosen_id' => $dosen->id,
            'kode_kelas' => 'A',
            'hari' => 'Rabu',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
            'ruang' => 'R.203',
            'kuota' => 1,
        ])->assertSessionHasErrors('kuota');
    }
}