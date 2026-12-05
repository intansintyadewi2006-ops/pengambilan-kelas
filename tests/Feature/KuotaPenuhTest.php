<?php

namespace Tests\Feature;

use App\Models\{Dosen, Kelas, Krs, Mahasiswa, MataKuliah, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KuotaPenuhTest extends TestCase
{
    use RefreshDatabase;

    private function buatMahasiswa(string $nim): User
    {
        $user = User::create([
            'name' => "Mhs $nim", 'email' => "$nim@unud.ac.id",
            'password' => bcrypt('password'), 'role' => 'mahasiswa',
        ]);
        Mahasiswa::create([
            'user_id' => $user->id, 'nim' => $nim, 'nama' => "Mhs $nim",
            'prodi' => 'Teknik Elektro', 'angkatan' => 2024,
        ]);
        return $user;
    }

    public function test_server_menolak_kelas_penuh(): void
    {
        $dosen = Dosen::create(['nidn' => '001', 'nama' => 'Dosen Uji']);
        $mk = MataKuliah::create(['kode' => 'TE900', 'nama' => 'MK Uji', 'sks' => 3, 'semester' => 5]);
        $kelas = Kelas::create([
            'mata_kuliah_id' => $mk->id, 'dosen_id' => $dosen->id, 'kode_kelas' => 'A',
            'hari' => 'Senin', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00',
            'ruang' => 'R1', 'kuota' => 1,
        ]);

        $userA = $this->buatMahasiswa('2405000001');
        $userB = $this->buatMahasiswa('2405000002');
        Krs::create(['mahasiswa_id' => $userA->mahasiswa->id, 'kelas_id' => $kelas->id, 'status' => 'aktif']);

        // ganti nama route sesuai hasil route:list
        $response = $this->actingAs($userB)
            ->post("/mahasiswa/kelas/{$kelas->id}/ambil");

        $response->assertStatus(302);
                $this->assertDatabaseMissing('krs', [
                    'mahasiswa_id' => $userB->mahasiswa->id, 'kelas_id' => $kelas->id,
                ]);
                $this->assertSame(1, Krs::where('kelas_id', $kelas->id)->where('status', 'aktif')->count());
            }
}