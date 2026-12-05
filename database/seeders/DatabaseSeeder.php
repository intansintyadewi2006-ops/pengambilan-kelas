<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Mahasiswa Demo Utama
        User::create([
            'name' => 'Admin SIMAK-NG',
            'email' => 'admin@unud.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $userMhs = User::create([
            'name' => 'Kadek Intan Sintya Dewi',
            'email' => 'mahasiswa@unud.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        $mhsUtama = Mahasiswa::create([
            'user_id' => $userMhs->id,
            'nim' => '2405541123',
            'nama' => 'Kadek Intan Sintya Dewi',
            'prodi' => 'Teknik Elektro',
            'angkatan' => 2024,
        ]);

        // 2. Data Master Dosen & Mata Kuliah
        $dosen1 = Dosen::create(['nidn' => '0012038801', 'nama' => 'Dr. Ir. I Made Sudarma, M.T.']);
        $dosen2 = Dosen::create(['nidn' => '0015079002', 'nama' => 'Ni Luh Putu Ariani, S.T., M.Cs.']);

        $mk1 = MataKuliah::create(['kode' => 'TE501', 'nama' => 'Pemrograman Internet', 'sks' => 3, 'semester' => 5]);
        $mk2 = MataKuliah::create(['kode' => 'TE502', 'nama' => 'Sistem Tertanam', 'sks' => 3, 'semester' => 5]);
        $mk3 = MataKuliah::create(['kode' => 'TE503', 'nama' => 'Jaringan Komputer', 'sks' => 3, 'semester' => 5]);
        $mk4 = MataKuliah::create(['kode' => 'TE504', 'nama' => 'Kecerdasan Buatan', 'sks' => 3, 'semester' => 5]);
        $mk5 = MataKuliah::create(['kode' => 'TE505', 'nama' => 'Sistem Kendali Digital', 'sks' => 3, 'semester' => 5]);

        // 3. Skenario Kelas untuk Demo (Langkah 17)
        // Skenario A: Kosong (0/30)
        $kelasKosong = Kelas::create([
            'mata_kuliah_id' => $mk1->id, 'dosen_id' => $dosen1->id, 'kode_kelas' => 'A',
            'hari' => 'Senin', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00',
            'ruang' => 'Lab Komputer 1', 'kuota' => 30,
        ]);

        // Skenario B: Berimpitan dengan kelasKosong (Senin 10:00-12:00 -> BUKAN bentrok)
        Kelas::create([
            'mata_kuliah_id' => $mk2->id, 'dosen_id' => $dosen2->id, 'kode_kelas' => 'A',
            'hari' => 'Senin', 'jam_mulai' => '10:00:00', 'jam_selesai' => '12:00:00',
            'ruang' => 'Lab Embedded', 'kuota' => 25,
        ]);

        // Skenario C: Bentrok dengan kelasKosong (Senin 09:00-11:00 -> BENTROK)
        Kelas::create([
            'mata_kuliah_id' => $mk3->id, 'dosen_id' => $dosen1->id, 'kode_kelas' => 'A',
            'hari' => 'Senin', 'jam_mulai' => '09:00:00', 'jam_selesai' => '11:00:00',
            'ruang' => 'Ruang B.201', 'kuota' => 30,
        ]);

        // Skenario D: Kelas A penuh (2/2) -> Kelas B kosong (0/2) jadi REKOMENDASI
        $kelasAPenuh = Kelas::create([
            'mata_kuliah_id' => $mk4->id, 'dosen_id' => $dosen2->id, 'kode_kelas' => 'A',
            'hari' => 'Selasa', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00',
            'ruang' => 'Ruang B.202', 'kuota' => 2,
        ]);

        Kelas::create([
            'mata_kuliah_id' => $mk4->id, 'dosen_id' => $dosen1->id, 'kode_kelas' => 'B',
            'hari' => 'Rabu', 'jam_mulai' => '13:00:00', 'jam_selesai' => '15:00:00',
            'ruang' => 'Ruang B.203', 'kuota' => 2,
        ]);

        // Skenario E: Hampir penuh (kuota 2, terisi 1 -> sisa 1), untuk uji kursi terakhir
        $kelasHampirPenuh = Kelas::create([
            'mata_kuliah_id' => $mk5->id, 'dosen_id' => $dosen2->id, 'kode_kelas' => 'A',
            'hari' => 'Kamis', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00',
            'ruang' => 'Ruang B.204', 'kuota' => 2,
        ]);

        // Mahasiswa dummy
        $buatMahasiswa = function (string $nama, string $email, string $nim) {
            $user = User::create([
                'name' => $nama, 'email' => $email,
                'password' => Hash::make('password'), 'role' => 'mahasiswa',
            ]);
            return Mahasiswa::create([
                'user_id' => $user->id, 'nim' => $nim, 'nama' => $nama,
                'prodi' => 'Teknik Elektro', 'angkatan' => 2024,
            ]);
        };

        $arya  = $buatMahasiswa('Arya Pratama', 'arya@unud.ac.id', '2405541124');
        $putri = $buatMahasiswa('Putri Lestari', 'putri@unud.ac.id', '2405541125');
        $made  = $buatMahasiswa('Made Wirawan', 'made@unud.ac.id', '2405541126'); // tidak diberi kelas, untuk uji kursi terakhir

        // Kelas A Kecerdasan Buatan penuh oleh Arya + Putri
        Krs::create(['mahasiswa_id' => $arya->id,  'kelas_id' => $kelasAPenuh->id, 'status' => 'aktif']);
        Krs::create(['mahasiswa_id' => $putri->id, 'kelas_id' => $kelasAPenuh->id, 'status' => 'aktif']);

        // Sistem Kendali Digital terisi 1 oleh Arya
        Krs::create(['mahasiswa_id' => $arya->id, 'kelas_id' => $kelasHampirPenuh->id, 'status' => 'aktif']);
    }
}