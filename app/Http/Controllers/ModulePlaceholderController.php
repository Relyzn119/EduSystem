<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Certificate;
use App\Models\Classroom;
use App\Models\Exam;
use App\Models\OlympiadEvent;
use App\Models\OlympiadRegistration;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ModulePlaceholderController extends Controller
{
    public function __invoke(Request $request, string $section): Response
    {
        $modules = [
            'admin.users' => [
                'title' => 'Manajemen Pengguna & Role',
                'category' => 'Admin',
                'description' => 'Kelola akun Admin, Guru, Pengawas, serta Siswa/Peserta (internal maupun eksternal). Mendukung multi-role melalui Spatie Laravel Permission sehingga mudah menambah role Juri di kemudian hari.',
                'highlights' => [
                    'Penugasan multi-role (contoh: Guru merangkap Pengawas)',
                    'Filter peserta internal vs peserta olimpiade lintas sekolah',
                    'Import massal data siswa dari Excel/CSV',
                ],
                'stats' => [
                    ['label' => 'Total Pengguna', 'value' => User::query()->count()],
                    ['label' => 'Total Sekolah Asal', 'value' => School::query()->count()],
                ],
            ],
            'admin.master' => [
                'title' => 'Data Master Akademik',
                'category' => 'Admin',
                'description' => 'Pengelolaan Tahun Ajaran, Semester, Kelas/Rombel, Mata Pelajaran, Bidang Olimpiade, serta database sekolah asal peserta.',
                'highlights' => [
                    'Daftar sekolah penyelenggara & sekolah eksternal',
                    'Pemetaan kelas/rombel untuk ujian sekolah',
                    'Pengaturan bidang lomba olimpiade aktif',
                ],
                'stats' => [
                    ['label' => 'Sekolah Terdaftar', 'value' => School::query()->count()],
                    ['label' => 'Kelas / Rombel', 'value' => Classroom::query()->count()],
                    ['label' => 'Mata Pelajaran', 'value' => Subject::query()->count()],
                ],
            ],
            'admin.olympiads' => [
                'title' => 'Event Olimpiade',
                'category' => 'Admin',
                'description' => 'Buat dan kelola event olimpiade publik lintas sekolah, atur jadwal babak (Penyisihan, Semifinal, Final), kuota peserta, aturan skor, dan verifikasi pendaftaran.',
                'highlights' => [
                    'Pendaftaran terbuka lintas sekolah dengan kode registrasi unik',
                    'Manajemen multi-babak dalam 1 event',
                    'Skema penilaian olimpiade (+4 / -1 / 0)',
                ],
                'stats' => [
                    ['label' => 'Event Olimpiade', 'value' => OlympiadEvent::query()->count()],
                    ['label' => 'Total Pendaftar', 'value' => OlympiadRegistration::query()->count()],
                ],
            ],
            'admin.announcements' => [
                'title' => 'Pengumuman & Sertifikat',
                'category' => 'Admin',
                'description' => 'Publikasikan pengumuman resmi ke landing page & dashboard peserta serta kelola kode e-sertifikat yang dapat diverifikasi secara publik.',
                'highlights' => [
                    'Pin pengumuman penting di landing page',
                    'Kode verifikasi sertifikat unik (contoh: OLM-2026-0001)',
                    'Kontrol validitas sertifikat secara real-time',
                ],
                'stats' => [
                    ['label' => 'Pengumuman', 'value' => Announcement::query()->count()],
                    ['label' => 'Sertifikat Terbit', 'value' => Certificate::query()->count()],
                ],
            ],
            'guru.exams' => [
                'title' => 'Paket & Jadwal Ujian',
                'category' => 'Guru',
                'description' => 'Rakit paket ujian sekolah maupun babak olimpiade dari Bank Soal (Pilihan Ganda & Esai), atur durasi, acak soal/opsi, token sesi, dan penugasan pengawas.',
                'highlights' => [
                    'Satu engine CBT untuk Ujian Sekolah, Tryout, dan Olimpiade',
                    'Acak urutan soal dan pilihan jawaban',
                    'Konfigurasi batas toleransi pelanggaran anti-cheat',
                ],
                'stats' => [
                    ['label' => 'Total Paket Ujian', 'value' => Exam::query()->count()],
                    ['label' => 'Ujian Sekolah', 'value' => Exam::query()->where('type', 'school')->count()],
                    ['label' => 'Ujian Olimpiade', 'value' => Exam::query()->where('type', 'olympiad')->count()],
                ],
            ],
            'guru.grading' => [
                'title' => 'Koreksi Esai & Hasil Nilai',
                'category' => 'Guru',
                'description' => 'Antrean koreksi manual untuk soal esai dengan tampilan rumus LaTeX/KaTeX, catatan penilai, serta rekap nilai otomatis untuk pilihan ganda.',
                'highlights' => [
                    'Koreksi otomatis untuk Pilihan Ganda',
                    'Rubrik dan catatan penilaian khusus soal Esai',
                    'Siap diperluas untuk role Juri (blind grading) di tahap berikutnya',
                ],
                'stats' => [
                    ['label' => 'Mata Pelajaran', 'value' => Subject::query()->count()],
                    ['label' => 'Sertifikat Terbit', 'value' => Certificate::query()->count()],
                ],
            ],
            'pengawas.sessions' => [
                'title' => 'Sesi, Token & Monitoring Live',
                'category' => 'Pengawas',
                'description' => 'Pantau peserta ujian secara langsung, kelola token masuk sesi, tangani reset perangkat, serta catat pelanggaran dan berita acara ujian.',
                'highlights' => [
                    'Generate & refresh token sesi ujian',
                    'Daftar status peserta (Belum Mulai / Mengerjakan / Selesai / Terputus)',
                    'Log pelanggaran pindah tab & keluar layar penuh',
                ],
                'stats' => [
                    ['label' => 'Sesi Ditugaskan', 'value' => $request->user()->proctoredExams()->count()],
                    ['label' => 'Total Sesi Sistem', 'value' => Exam::query()->count()],
                ],
            ],
            'siswa.exams' => [
                'title' => 'Ujian Sekolah Saya',
                'category' => 'Siswa / Peserta',
                'description' => 'Daftar jadwal ujian sekolah sesuai kelas dan semester aktif lengkap dengan status pengerjaan serta input token ruang ujian.',
                'highlights' => [
                    'Antarmuka pengerjaan fullscreen khusus tanpa distraksi',
                    'Auto-save jawaban & penanda ragu-ragu',
                    'Dukungan tampilan rumus matematika jernih (KaTeX)',
                ],
                'stats' => [
                    ['label' => 'Jadwal Ujian', 'value' => Exam::query()->where('type', 'school')->count()],
                ],
            ],
            'siswa.olympiads' => [
                'title' => 'Olimpiade & Sertifikat Saya',
                'category' => 'Siswa / Peserta',
                'description' => 'Daftar ke event olimpiade lintas sekolah yang sedang dibuka, pantau status verifikasi, jadwal babak, hasil peringkat, dan unduh e-sertifikat.',
                'highlights' => [
                    'Kode registrasi otomatis per bidang lomba',
                    'Notifikasi lolos ke babak berikutnya',
                    'E-sertifikat terintegrasi dengan halaman cek keaslian publik',
                ],
                'stats' => [
                    ['label' => 'Event Terbuka', 'value' => OlympiadEvent::query()->where('status', 'open')->count()],
                    ['label' => 'Pendaftaran Saya', 'value' => $request->user()->olympiadRegistrations()->count()],
                ],
            ],
        ];

        abort_unless(isset($modules[$section]), 404);

        return Inertia::render('modules/Overview', [
            'section' => $section,
            'module' => $modules[$section],
        ]);
    }
}
