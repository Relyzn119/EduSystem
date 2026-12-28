<?php

namespace Database\Seeders;

use App\Enums\ExamStatus;
use App\Enums\ExamType;
use App\Enums\QuestionType;
use App\Enums\RoleName;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Certificate;
use App\Models\Classroom;
use App\Models\Exam;
use App\Models\OlympiadEvent;
use App\Models\OlympiadRegistration;
use App\Models\OlympiadRound;
use App\Models\Question;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $hostSchool = School::firstOrCreate(
            ['npsn' => '20260001'],
            [
                'name' => 'SMA Methodist',
                'level' => 'SMA',
                'city' => 'Medan',
                'is_host' => true,
                'address' => 'Jl. Hang Tuah No. 4, Madras Hulu, Kec. Medan Polonia, Kota Medan, Sumatera Utara 20152',
            ],
        );

        $externalSchools = collect([
            ['npsn' => '20219234', 'name' => 'SMAN 3 Bandung', 'level' => 'SMA', 'city' => 'Bandung'],
            ['npsn' => '20102561', 'name' => 'SMAN 8 Jakarta', 'level' => 'SMA', 'city' => 'Jakarta'],
            ['npsn' => '20403165', 'name' => 'SMAN 1 Yogyakarta', 'level' => 'SMA', 'city' => 'Yogyakarta'],
            ['npsn' => '20532245', 'name' => 'SMAN 5 Surabaya', 'level' => 'SMA', 'city' => 'Surabaya'],
        ])->map(fn (array $data): School => School::firstOrCreate(['npsn' => $data['npsn']], [...$data, 'is_host' => false]));

        $academicYear = AcademicYear::firstOrCreate(
            ['name' => '2026/2027', 'semester' => 'ganjil'],
            ['is_active' => true],
        );

        $classroomX = Classroom::firstOrCreate(
            ['academic_year_id' => $academicYear->id, 'name' => 'X MIPA 1'],
            ['grade_level' => 10],
        );
        $classroomXI = Classroom::firstOrCreate(
            ['academic_year_id' => $academicYear->id, 'name' => 'XI MIPA 1'],
            ['grade_level' => 11],
        );
        Classroom::firstOrCreate(
            ['academic_year_id' => $academicYear->id, 'name' => 'XII MIPA 1'],
            ['grade_level' => 12],
        );

        $subjects = collect([
            [
                'code' => 'MTK',
                'name' => 'Matematika',
                'description' => 'Aljabar, geometri, kombinatorika, dan teori bilangan dengan dukungan notasi LaTeX penuh.',
                'is_olympiad_field' => true,
                'color' => '#3b82f6',
            ],
            [
                'code' => 'FIS',
                'name' => 'Fisika',
                'description' => 'Mekanika, termodinamika, listrik-magnet, dan fisika modern berbasis analisis kuantitatif.',
                'is_olympiad_field' => true,
                'color' => '#6366f1',
            ],
            [
                'code' => 'KIM',
                'name' => 'Kimia',
                'description' => 'Stoikiometri, kinetika, kesetimbangan, dan kimia organik terapan.',
                'is_olympiad_field' => true,
                'color' => '#0ea5e9',
            ],
            [
                'code' => 'BIO',
                'name' => 'Biologi',
                'description' => 'Biologi sel, genetika molekuler, ekologi, dan fisiologi makhluk hidup.',
                'is_olympiad_field' => true,
                'color' => '#10b981',
            ],
            [
                'code' => 'INF',
                'name' => 'Informatika',
                'description' => 'Algoritma, logika matematika, struktur data, dan pemecahan masalah komputasi.',
                'is_olympiad_field' => true,
                'color' => '#f59e0b',
            ],
            [
                'code' => 'BIN',
                'name' => 'Bahasa Inggris',
                'description' => 'Reading comprehension, grammar, dan academic writing untuk ujian sekolah.',
                'is_olympiad_field' => false,
                'color' => '#8b5cf6',
            ],
        ])->mapWithKeys(fn (array $data): array => [
            $data['code'] => Subject::firstOrCreate(['code' => $data['code']], $data),
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@ujian.test'],
            [
                'school_id' => $hostSchool->id,
                'name' => 'Dr. Hendra Wijaya',
                'identifier_number' => '197804122005011001',
                'phone' => '081200000001',
                'is_internal' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );
        $admin->syncRoles([RoleName::Admin->value]);

        // Guru yang juga merangkap sebagai Pengawas (demo multi-role)
        $guru = User::firstOrCreate(
            ['email' => 'guru@ujian.test'],
            [
                'school_id' => $hostSchool->id,
                'name' => 'Siti Rahmawati, M.Pd.',
                'identifier_number' => '198607192010012004',
                'phone' => '081200000002',
                'is_internal' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );
        $guru->syncRoles([RoleName::Guru->value, RoleName::Pengawas->value]);

        $pengawas = User::firstOrCreate(
            ['email' => 'pengawas@ujian.test'],
            [
                'school_id' => $hostSchool->id,
                'name' => 'Budi Santoso, S.Kom.',
                'identifier_number' => '199103252019031007',
                'phone' => '081200000003',
                'is_internal' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );
        $pengawas->syncRoles([RoleName::Pengawas->value]);

        $internalStudent = User::firstOrCreate(
            ['email' => 'siswa@ujian.test'],
            [
                'school_id' => $hostSchool->id,
                'classroom_id' => $classroomXI->id,
                'name' => 'Nadia Putri Pratama',
                'identifier_number' => '0084129301',
                'phone' => '081200000004',
                'is_internal' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );
        $internalStudent->syncRoles([RoleName::Siswa->value]);

        $externalStudent = User::firstOrCreate(
            ['email' => 'peserta@ujian.test'],
            [
                'school_id' => $externalSchools[0]->id,
                'name' => 'Raka Mahendra',
                'identifier_number' => '0089981122',
                'phone' => '081200000005',
                'is_internal' => false,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );
        $externalStudent->syncRoles([RoleName::Siswa->value]);

        // Sample questions with LaTeX formulas
        if (Question::count() === 0) {
            $q1 = Question::create([
                'subject_id' => $subjects['MTK']->id,
                'created_by' => $guru->id,
                'type' => QuestionType::MultipleChoice,
                'difficulty' => 'hard',
                'body' => 'Jika akar-akar persamaan kuadrat $x^2 - 6x + k = 0$ adalah $\alpha$ dan $\beta$ dengan $\alpha^2 + \beta^2 = 20$, maka nilai $k$ adalah...',
                'explanation' => 'Gunakan identitas $\alpha^2 + \beta^2 = (\alpha + \beta)^2 - 2\alpha\beta = 6^2 - 2k = 20 \implies 2k = 16 \implies k = 8$.',
                'default_score' => 4,
                'is_olympiad' => true,
            ]);
            $q1->options()->createMany([
                ['label' => 'A', 'body' => '$4$', 'is_correct' => false, 'order' => 1],
                ['label' => 'B', 'body' => '$6$', 'is_correct' => false, 'order' => 2],
                ['label' => 'C', 'body' => '$8$', 'is_correct' => true, 'order' => 3],
                ['label' => 'D', 'body' => '$10$', 'is_correct' => false, 'order' => 4],
                ['label' => 'E', 'body' => '$12$', 'is_correct' => false, 'order' => 5],
            ]);

            $q2 = Question::create([
                'subject_id' => $subjects['MTK']->id,
                'created_by' => $guru->id,
                'type' => QuestionType::MultipleChoice,
                'difficulty' => 'medium',
                'body' => 'Nilai dari integral tentu $$\int_{0}^{2} (3x^2 - 2x + 1)\,dx$$ adalah...',
                'explanation' => '$\left[x^3 - x^2 + x\right]_0^2 = (8 - 4 + 2) - 0 = 6$.',
                'default_score' => 4,
                'is_olympiad' => false,
            ]);
            $q2->options()->createMany([
                ['label' => 'A', 'body' => '$4$', 'is_correct' => false, 'order' => 1],
                ['label' => 'B', 'body' => '$6$', 'is_correct' => true, 'order' => 2],
                ['label' => 'C', 'body' => '$8$', 'is_correct' => false, 'order' => 3],
                ['label' => 'D', 'body' => '$10$', 'is_correct' => false, 'order' => 4],
                ['label' => 'E', 'body' => '$12$', 'is_correct' => false, 'order' => 5],
            ]);

            $q3 = Question::create([
                'subject_id' => $subjects['FIS']->id,
                'created_by' => $guru->id,
                'type' => QuestionType::MultipleChoice,
                'difficulty' => 'medium',
                'body' => 'Sebuah benda bermassa $m = 2\text{ kg}$ bergerak lurus berubah beraturan dengan percepatan $a = 3\text{ m/s}^2$. Besar gaya total $F = m \cdot a$ yang bekerja pada benda adalah...',
                'explanation' => 'Hukum II Newton: $F = m \cdot a = 2 \times 3 = 6\text{ N}$.',
                'default_score' => 4,
                'is_olympiad' => true,
            ]);
            $q3->options()->createMany([
                ['label' => 'A', 'body' => '$3\text{ N}$', 'is_correct' => false, 'order' => 1],
                ['label' => 'B', 'body' => '$5\text{ N}$', 'is_correct' => false, 'order' => 2],
                ['label' => 'C', 'body' => '$6\text{ N}$', 'is_correct' => true, 'order' => 3],
                ['label' => 'D', 'body' => '$9\text{ N}$', 'is_correct' => false, 'order' => 4],
                ['label' => 'E', 'body' => '$12\text{ N}$', 'is_correct' => false, 'order' => 5],
            ]);

            $q4 = Question::create([
                'subject_id' => $subjects['MTK']->id,
                'created_by' => $guru->id,
                'type' => QuestionType::Essay,
                'difficulty' => 'hots',
                'body' => 'Buktikan bahwa untuk setiap bilangan asli $n \ge 1$ berlaku identitas: $$\sum_{k=1}^{n} k = \frac{n(n+1)}{2}$$',
                'answer_key_text' => 'Gunakan induksi matematika: basis $n=1$ benar ($1 = \frac{1(2)}{2}$). Asumsikan benar untuk $n=m$, lalu tunjukkan untuk $n=m+1$: $\frac{m(m+1)}{2} + (m+1) = \frac{(m+1)(m+2)}{2}$.',
                'default_score' => 20,
                'is_olympiad' => true,
            ]);

            // Olympiad Events
            $featuredEvent = OlympiadEvent::firstOrCreate(
                ['slug' => 'methodist-science-olympiad-2027'],
                [
                    'title' => 'Methodist Science Olympiad 2027',
                    'subtitle' => 'Kompetisi Sains & Matematika Tingkat Nasional Antar Pelajar SMA/SMK/MA',
                    'description' => 'Ajang tahunan yang diselenggarakan oleh SMA Methodist dan terbuka bagi seluruh pelajar dari berbagai sekolah di Indonesia. Dilengkapi sistem CBT anti-curang, soal berstandar olimpiade dengan notasi LaTeX, serta e-sertifikat terverifikasi.',
                    'theme_badge' => 'Pendaftaran Dibuka',
                    'registration_start' => now()->subDays(5),
                    'registration_end' => now()->addDays(25),
                    'event_date' => now()->addDays(35),
                    'quota' => 500,
                    'fee_amount' => 0,
                    'status' => 'open',
                    'is_featured' => true,
                ],
            );
            $featuredEvent->subjects()->sync([
                $subjects['MTK']->id,
                $subjects['FIS']->id,
                $subjects['KIM']->id,
                $subjects['BIO']->id,
                $subjects['INF']->id,
            ]);

            $round1 = OlympiadRound::firstOrCreate(
                ['olympiad_event_id' => $featuredEvent->id, 'round_order' => 1],
                [
                    'name' => 'Babak Penyisihan (Online CBT)',
                    'starts_at' => now()->addDays(35)->setTime(8, 0),
                    'ends_at' => now()->addDays(35)->setTime(10, 0),
                    'description' => '40 soal pilihan ganda berstandar olimpiade. Sistem skor: Benar +4, Salah -1, Kosong 0.',
                ],
            );
            OlympiadRound::firstOrCreate(
                ['olympiad_event_id' => $featuredEvent->id, 'round_order' => 2],
                [
                    'name' => 'Babak Semifinal',
                    'starts_at' => now()->addDays(45)->setTime(9, 0),
                    'ends_at' => now()->addDays(45)->setTime(11, 30),
                    'description' => '25 soal pilihan ganda kompleks & analisis mendalam dengan pengawasan langsung.',
                ],
            );
            OlympiadRound::firstOrCreate(
                ['olympiad_event_id' => $featuredEvent->id, 'round_order' => 3],
                [
                    'name' => 'Babak Final & Penganugerahan',
                    'starts_at' => now()->addDays(55)->setTime(8, 30),
                    'ends_at' => now()->addDays(55)->setTime(12, 0),
                    'description' => '5 soal esai pembuktian & studi kasus yang dinilai langsung oleh dewan juri.',
                ],
            );

            $upcomingEvent = OlympiadEvent::firstOrCreate(
                ['slug' => 'math-logic-challenge-2027'],
                [
                    'title' => 'Math & Logic Challenge 2027',
                    'subtitle' => 'Uji Ketajaman Logika & Pemecahan Masalah Matematika Lintas Sekolah',
                    'description' => 'Kompetisi tematik satu hari untuk mengasah penalaran analitis, teori bilangan, dan kombinatorika dasar.',
                    'theme_badge' => 'Segera Hadir',
                    'registration_start' => now()->addDays(30),
                    'registration_end' => now()->addDays(60),
                    'event_date' => now()->addDays(70),
                    'quota' => 300,
                    'fee_amount' => 0,
                    'status' => 'draft',
                    'is_featured' => false,
                ],
            );
            $upcomingEvent->subjects()->sync([$subjects['MTK']->id, $subjects['INF']->id]);

            OlympiadRegistration::firstOrCreate(
                [
                    'olympiad_event_id' => $featuredEvent->id,
                    'user_id' => $externalStudent->id,
                    'subject_id' => $subjects['MTK']->id,
                ],
                [
                    'school_id' => $externalSchools[0]->id,
                    'registration_code' => 'MSO27-MTK-0001',
                    'status' => 'verified',
                    'registered_at' => now()->subDays(2),
                ],
            );
            OlympiadRegistration::firstOrCreate(
                [
                    'olympiad_event_id' => $featuredEvent->id,
                    'user_id' => $internalStudent->id,
                    'subject_id' => $subjects['FIS']->id,
                ],
                [
                    'school_id' => $hostSchool->id,
                    'registration_code' => 'MSO27-FIS-0002',
                    'status' => 'verified',
                    'registered_at' => now()->subDay(),
                ],
            );

            // Sample Exams
            $schoolExam = Exam::create([
                'title' => 'Penilaian Tengah Semester - Matematika XI',
                'type' => ExamType::School,
                'subject_id' => $subjects['MTK']->id,
                'classroom_id' => $classroomXI->id,
                'created_by' => $guru->id,
                'duration_minutes' => 90,
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'token' => 'PTS26M',
                'token_expires_at' => now()->addDays(2)->setTime(10, 0),
                'passing_score' => 75,
                'status' => ExamStatus::Scheduled,
            ]);
            $schoolExam->questions()->attach([
                $q2->id => ['order' => 1, 'score_weight' => 4],
                $q4->id => ['order' => 2, 'score_weight' => 20],
            ]);
            $schoolExam->proctors()->sync([$guru->id, $pengawas->id]);

            $olympiadExam = Exam::create([
                'title' => 'Penyisihan MSO 2027 - Bidang Matematika',
                'type' => ExamType::Olympiad,
                'subject_id' => $subjects['MTK']->id,
                'olympiad_round_id' => $round1->id,
                'created_by' => $guru->id,
                'duration_minutes' => 120,
                'starts_at' => now()->addDays(35)->setTime(8, 0),
                'ends_at' => now()->addDays(35)->setTime(10, 0),
                'token' => 'MSO27X',
                'token_expires_at' => now()->addDays(35)->setTime(10, 0),
                'score_correct' => 4,
                'score_wrong' => -1,
                'score_empty' => 0,
                'status' => ExamStatus::Scheduled,
            ]);
            $olympiadExam->questions()->attach([
                $q1->id => ['order' => 1, 'score_weight' => 4],
                $q3->id => ['order' => 2, 'score_weight' => 4],
                $q4->id => ['order' => 3, 'score_weight' => 20],
            ]);
            $olympiadExam->proctors()->sync([$pengawas->id]);

            // Sample Certificates for public verification
            Certificate::firstOrCreate(
                ['certificate_code' => 'OLM-2026-0001'],
                [
                    'user_id' => $externalStudent->id,
                    'recipient_name' => 'Raka Mahendra',
                    'school_name' => 'SMAN 3 Bandung',
                    'olympiad_event_id' => $featuredEvent->id,
                    'event_title' => 'Methodist Science Olympiad 2026',
                    'subject_name' => 'Matematika',
                    'achievement' => 'Juara 1 — Medali Emas',
                    'issued_at' => now()->subMonths(6)->toDateString(),
                    'is_valid' => true,
                ],
            );
            Certificate::firstOrCreate(
                ['certificate_code' => 'OLM-2026-0002'],
                [
                    'user_id' => $internalStudent->id,
                    'recipient_name' => 'Nadia Putri Pratama',
                    'school_name' => 'SMA Methodist',
                    'olympiad_event_id' => $featuredEvent->id,
                    'event_title' => 'Methodist Science Olympiad 2026',
                    'subject_name' => 'Fisika',
                    'achievement' => 'Juara 2 — Medali Perak',
                    'issued_at' => now()->subMonths(6)->toDateString(),
                    'is_valid' => true,
                ],
            );
        }

        // Public announcements
        Announcement::firstOrCreate(
            ['slug' => 'pembukaan-pendaftaran-mso-2027'],
            [
                'title' => 'Pembukaan Pendaftaran Methodist Science Olympiad 2027',
                'category' => 'olimpiade',
                'summary' => 'Pendaftaran peserta dari seluruh SMA/SMK/MA se-Indonesia resmi dibuka secara daring dan gratis.',
                'body' => 'Peserta dapat membuat akun secara mandiri menggunakan menu Daftar Peserta, memilih asal sekolah, lalu mendaftar pada bidang lomba yang diminati.',
                'is_public' => true,
                'is_pinned' => true,
                'published_at' => now()->subDays(3),
                'created_by' => $admin->id,
            ],
        );
        Announcement::firstOrCreate(
            ['slug' => 'panduan-teknis-simulasi-cbt'],
            [
                'title' => 'Panduan Teknis & Simulasi CBT Anti-Curang',
                'category' => 'olimpiade',
                'summary' => 'Seluruh peserta wajib memastikan koneksi stabil serta membaca tata tertib mode fullscreen sebelum hari pelaksanaan.',
                'body' => 'Sistem mencatat perpindahan tab dan keluar layar penuh secara otomatis. Jika melampaui batas toleransi, pengawas akan menerima notifikasi real-time.',
                'is_public' => true,
                'is_pinned' => false,
                'published_at' => now()->subDays(1),
                'created_by' => $admin->id,
            ],
        );
        Announcement::firstOrCreate(
            ['slug' => 'jadwal-penilaian-tengah-semester-ganjil'],
            [
                'title' => 'Jadwal Penilaian Tengah Semester (PTS) Ganjil 2026/2027',
                'category' => 'ujian',
                'summary' => 'Siswa internal diharapkan mengecek jadwal ruang ujian dan menyiapkan akun masing-masing.',
                'body' => 'Token ujian akan dibagikan oleh pengawas ruang 10 menit sebelum sesi dimulai.',
                'is_public' => true,
                'is_pinned' => false,
                'published_at' => now()->subHours(8),
                'created_by' => $admin->id,
            ],
        );

        // Suppress unused variable warnings
        unset($classroomX);
    }
}
