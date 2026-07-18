<?php

namespace Database\Seeders;

use App\Models\KegiatanMbkm;
use App\Models\MataKuliah;
use App\Models\PengajuanKonversi;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── Create Demo Users ─────────────────────────────────

        $mahasiswa = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@sikonver.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '19020301',
            'program_studi' => 'Teknik Informatika',
        ]);

        $mahasiswa2 = User::create([
            'name' => 'Andi Saputra',
            'email' => 'andi@sikonver.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '19020302',
            'program_studi' => 'Teknik Informatika',
        ]);

        $mahasiswa3 = User::create([
            'name' => 'Citra Dewi',
            'email' => 'citra@sikonver.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '19020412',
            'program_studi' => 'Sistem Informasi',
        ]);

        $kaprodi = User::create([
            'name' => 'Dr. Budi Santoso',
            'email' => 'kaprodi@sikonver.test',
            'password' => Hash::make('password'),
            'role' => 'kaprodi',
            'program_studi' => 'Teknik Informatika',
        ]);

        $admin = User::create([
            'name' => 'Admin SIKONVER',
            'email' => 'admin@sikonver.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // ── Create Mata Kuliah (Master Data) ──────────────────

        $mk1 = MataKuliah::create([
            'kode_mk' => 'CS101',
            'nama_mk' => 'Pengantar Ilmu Komputer',
            'sks' => 3,
            'program_studi' => 'Teknik Informatika',
            'deskripsi_cpmk' => 'Mahasiswa mampu memahami konsep dasar ilmu komputer, termasuk algoritma, struktur data dasar, dan logika pemrograman. Mampu mengidentifikasi dan menyelesaikan masalah komputasi sederhana.',
        ]);

        $mk2 = MataKuliah::create([
            'kode_mk' => 'MK205',
            'nama_mk' => 'Struktur Data',
            'sks' => 4,
            'program_studi' => 'Teknik Informatika',
            'deskripsi_cpmk' => 'Mahasiswa mampu mengimplementasikan berbagai struktur data (array, linked list, stack, queue, tree, graph) dan menganalisis kompleksitas algoritmanya.',
        ]);

        $mk3 = MataKuliah::create([
            'kode_mk' => 'KU101',
            'nama_mk' => 'Bahasa Indonesia',
            'sks' => 2,
            'program_studi' => 'Mata Kuliah Umum',
            'deskripsi_cpmk' => 'Mahasiswa mampu menulis karya ilmiah menggunakan Bahasa Indonesia yang baik dan benar, serta mampu menyusun presentasi akademik secara efektif.',
        ]);

        $mk4 = MataKuliah::create([
            'kode_mk' => 'IF301',
            'nama_mk' => 'Pemrograman Web Lanjut',
            'sks' => 3,
            'program_studi' => 'Sistem Informasi',
            'deskripsi_cpmk' => 'Mahasiswa mampu membangun aplikasi web menggunakan framework Javascript modern, menerapkan desain antarmuka adaptif, dan mengonsumsi Web Service/API. Memahami konsep REST API dan arsitektur client-server.',
        ]);

        $mk5 = MataKuliah::create([
            'kode_mk' => 'IF302',
            'nama_mk' => 'Desain Antarmuka Pengguna',
            'sks' => 3,
            'program_studi' => 'Teknik Informatika',
            'deskripsi_cpmk' => 'Mahasiswa mampu merancang dan mengevaluasi antarmuka pengguna menggunakan prinsip-prinsip UX design, melakukan riset pengguna, wireframing, dan prototyping.',
        ]);

        $mk6 = MataKuliah::create([
            'kode_mk' => 'SI204',
            'nama_mk' => 'Interaksi Manusia dan Komputer',
            'sks' => 3,
            'program_studi' => 'Sistem Informasi',
            'deskripsi_cpmk' => 'Mahasiswa mampu menerapkan prinsip-prinsip interaksi manusia dan komputer, melakukan usability testing, dan mengevaluasi pengalaman pengguna secara sistematis.',
        ]);

        // ── Create Sample Kegiatan MBKM ───────────────────────

        $kegiatan1 = KegiatanMbkm::create([
            'user_id' => $mahasiswa->id,
            'nama_program' => 'Studi Independen Bersertifikat',
            'nama_mitra' => 'PT Teknologi Nusantara Raya',
            'posisi' => 'UI/UX Designer',
            'jumlah_sks' => 20,
            'deskripsi_kegiatan' => 'Melakukan riset pengguna, wireframing, prototyping menggunakan Figma. Menerapkan prinsip-prinsip UX design dalam proyek nyata. Melakukan usability testing dan iterasi desain berdasarkan feedback pengguna. Mengembangkan frontend dengan React.js dan responsive web design.',
            'status' => 'submitted',
        ]);

        $kegiatan2 = KegiatanMbkm::create([
            'user_id' => $mahasiswa2->id,
            'nama_program' => 'Studi Independen',
            'nama_mitra' => 'Bangkit Academy',
            'posisi' => 'Machine Learning Engineer',
            'jumlah_sks' => 20,
            'deskripsi_kegiatan' => 'Mempelajari fundamental machine learning, deep learning, dan deployment model ML. Mengerjakan proyek capstone berupa aplikasi berbasis AI.',
            'status' => 'submitted',
        ]);

        $kegiatan3 = KegiatanMbkm::create([
            'user_id' => $mahasiswa3->id,
            'nama_program' => 'Pertukaran Mahasiswa Merdeka',
            'nama_mitra' => 'Universitas Gadjah Mada',
            'posisi' => 'Mahasiswa Pertukaran',
            'jumlah_sks' => 20,
            'deskripsi_kegiatan' => 'Mengikuti perkuliahan di program studi Sistem Informasi UGM, mengambil mata kuliah terkait Data Science dan Analitik Bisnis.',
            'status' => 'submitted',
        ]);

        // ── Create Sample Pengajuan Konversi ──────────────────

        PengajuanKonversi::create([
            'kegiatan_mbkm_id' => $kegiatan1->id,
            'mata_kuliah_id' => $mk5->id,
            'ai_similarity_score' => 92.00,
            'status_approval' => 'approved',
            'catatan_kaprodi' => 'Kompetensi teknis selaras dengan CPL.',
            'approved_by' => $kaprodi->id,
            'approved_at' => now()->subDays(5),
        ]);

        PengajuanKonversi::create([
            'kegiatan_mbkm_id' => $kegiatan1->id,
            'mata_kuliah_id' => $mk6->id,
            'ai_similarity_score' => 85.00,
            'status_approval' => 'approved',
            'approved_by' => $kaprodi->id,
            'approved_at' => now()->subDays(5),
        ]);

        PengajuanKonversi::create([
            'kegiatan_mbkm_id' => $kegiatan1->id,
            'mata_kuliah_id' => $mk4->id,
            'ai_similarity_score' => 45.00,
            'status_approval' => 'pending',
        ]);

        PengajuanKonversi::create([
            'kegiatan_mbkm_id' => $kegiatan2->id,
            'mata_kuliah_id' => $mk1->id,
            'ai_similarity_score' => 78.50,
            'status_approval' => 'pending',
        ]);

        PengajuanKonversi::create([
            'kegiatan_mbkm_id' => $kegiatan3->id,
            'mata_kuliah_id' => $mk2->id,
            'ai_similarity_score' => 65.00,
            'status_approval' => 'pending',
        ]);
    }
}
