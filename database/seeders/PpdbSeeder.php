<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\PpdbSetting;
use App\Models\PpdbWave;
use App\Models\PpdbRegistration;
use App\Models\PpdbDocument;
use Illuminate\Support\Facades\Hash;

class PpdbSeeder extends Seeder
{
    public function run(): void
    {
        // ===============================
        // 1. USER DUMMY
        // ===============================
        $user = User::firstOrCreate(
            ['email' => 'ppdb@test.com'],
            [
                'name' => 'Calon Siswa Dummy',
                'password' => bcrypt('password'),
            ]
        );

        // ===============================
        // 2. SETTING PPDB
        // ===============================
        $setting = PpdbSetting::firstOrCreate(
            ['tahun_ajaran' => '2025 / 2026']
        );

        // ===============================
        // 3. GELOMBANG PPDB
        // ===============================
        $wave = PpdbWave::firstOrCreate(
            ['ppdb_setting_id' => $setting->id, 'nama_gelombang' => 'Gelombang 1'],
            [
                'tanggal_mulai' => now()->subDays(10),
                'tanggal_selesai' => now()->addDays(30),
                'kuota' => 100,
                'status' => 'open'
            ]
        );

        // ===============================
        // 4. REGISTRASI PPDB
        // ===============================
        $registration = PpdbRegistration::firstOrCreate(
            ['user_id' => $user->id, 'ppdb_wave_id' => $wave->id],
            [
                'no_pendaftaran' => 'PPDB-' . now()->format('YmdHis'),
                'nama_lengkap' => $user->name,
                'jenis_kelamin' => 'L', // L atau P
                'tempat_lahir' => 'Kota Dummy',
                'tanggal_lahir' => now()->subYears(15)->format('Y-m-d'),
                'agama' => 'Islam',
                'alamat' => 'Jl. Contoh No.1',
                'asal_sekolah' => 'SMP Contoh',
                'pilihan_jurusan' => 'IPA',
                'status' => 'pending',
            ]
        );

        // ===============================
        // 5. DOKUMEN PPDB
        // ===============================
        PpdbDocument::firstOrCreate(
            ['ppdb_registration_id' => $registration->id],
            [
                'kk' => 'dummy/kk.pdf',
                'akta' => 'dummy/akta.pdf',
                'ijazah' => 'dummy/ijazah.pdf',
                'foto' => 'dummy/foto.jpg',
            ]
        );
    }
}
