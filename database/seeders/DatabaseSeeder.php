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

        // Skenario D: Hampir Penuh (kuota 2, terisi 1 -> sisa 1) & Penuh (kuota 1, terisi 1 -> 0)
        $kelasHampirPenuh = Kelas::create([
            'mata_kuliah_id' => $mk4->id, 'dosen_id' => $dosen2->id, 'kode_kelas' => 'A',
            'hari' => 'Selasa', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00',
            'ruang' => 'Ruang B.202', 'kuota' => 2,
        ]);

        $kelasPenuh = Kelas::create([
            'mata_kuliah_id' => $mk4->id, 'dosen_id' => $dosen1->id, 'kode_kelas' => 'B',
            'hari' => 'Rabu', 'jam_mulai' => '13:00:00', 'jam_selesai' => '15:00:00',
            'ruang' => 'Ruang B.203', 'kuota' => 1,
        ]);

        // Buat 1 mahasiswa dummy lain untuk mengisi slot kelasHampirPenuh dan kelasPenuh
        $userDummy = User::create([
            'name' => 'Arya Pratama',
            'email' => 'arya@unud.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);
        $mhsDummy = Mahasiswa::create([
            'user_id' => $userDummy->id, 'nim' => '2405541124',
            'nama' => 'Arya Pratama', 'prodi' => 'Teknik Elektro', 'angkatan' => 2024,
        ]);

        Krs::create(['mahasiswa_id' => $mhsDummy->id, 'kelas_id' => $kelasHampirPenuh->id, 'status' => 'aktif']);
        Krs::create(['mahasiswa_id' => $mhsDummy->id, 'kelas_id' => $kelasPenuh->id, 'status' => 'aktif']);
    }
}