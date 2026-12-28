<?php

use App\Models\Certificate;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamToken;
use App\Models\Question;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('guru can create question, set manual selection, and randomize exam questions', function () {
    $this->seed(DatabaseSeeder::class);

    $guru = User::where('email', 'guru@ujian.test')->firstOrFail();
    $exam = Exam::firstOrFail();
    $allQuestionIds = Question::pluck('id')->all();

    $this->actingAs($guru)
        ->post(route('guru.questions.select'), [
            'exam_id' => $exam->id,
            'selected_ids' => $allQuestionIds,
        ])
        ->assertRedirect();

    expect($exam->fresh()->model_ujian)->toBe('manual')
        ->and($exam->questions()->count())->toBe(count($allQuestionIds));

    $this->actingAs($guru)
        ->post(route('guru.questions.randomize'), [
            'exam_id' => $exam->id,
            'tipe_acak' => 'semua_sama',
            'jumlah_soal' => 2,
            'tingkat_kesulitan' => 'normal',
            'scope_subject' => false,
        ])
        ->assertRedirect();

    expect($exam->fresh()->model_ujian)->toBe('acak')
        ->and($exam->fresh()->tipe_acak)->toBe('semua_sama')
        ->and($exam->questions()->count())->toBe(2);
});

test('full hospital-style exam flow: personal token, take, submit, review, certificate, and reset', function () {
    $this->seed(DatabaseSeeder::class);

    $pengawas = User::where('email', 'pengawas@ujian.test')->firstOrFail();
    $siswa = User::where('email', 'siswa@ujian.test')->firstOrFail();
    $exam = Exam::where('type', 'school')->firstOrFail();

    // 1. Pengawas generates personal token
    $this->actingAs($pengawas)
        ->post(route('pengawas.tokens.store'), [
            'exam_id' => $exam->id,
            'user_id' => $siswa->id,
            'durasi_menit' => 45,
        ])
        ->assertRedirect();

    $token = ExamToken::where('exam_id', $exam->id)
        ->where('user_id', $siswa->id)
        ->firstOrFail();

    expect($token->is_used)->toBeFalse()
        ->and(strlen($token->kode_token))->toBe(6);

    // 2. Siswa starts exam using personal token
    $response = $this->actingAs($siswa)->post(route('siswa.exams.start'), [
        'token' => $token->kode_token,
    ]);

    $attempt = ExamAttempt::where('exam_id', $exam->id)
        ->where('user_id', $siswa->id)
        ->firstOrFail();

    $response->assertRedirect(route('siswa.exams.take', $attempt));
    expect($token->fresh()->is_used)->toBeTrue();

    // 3. Siswa submits correct MC answer
    $attempt->load('answers.question.options');
    $answersPayload = $attempt->answers->map(function ($ans) {
        $correctOption = $ans->question->options->firstWhere('is_correct', true);

        return [
            'question_id' => $ans->question_id,
            'selected_option_id' => $correctOption?->id,
            'essay_answer' => 'Bukti induksi matematika lengkap.',
            'is_flagged' => false,
        ];
    })->all();

    $this->actingAs($siswa)
        ->post(route('siswa.exams.submit', $attempt), ['answers' => $answersPayload])
        ->assertRedirect(route('siswa.exams'));

    $attempt->refresh();
    expect($attempt->status)->toBe('completed')
        ->and($attempt->jawaban_benar)->toBe(1)
        ->and($attempt->nomor_sertifikat)->toStartWith('CERT/OLM/');

    // 4. Certificate auto-registered for public verification + downloadable
    $certificate = Certificate::where('certificate_code', $attempt->nomor_sertifikat)->first();
    expect($certificate)->not->toBeNull();

    $this->actingAs($siswa)
        ->get(route('certificates.download', $attempt))
        ->assertOk();

    // 5. Review endpoint returns attempt details
    $this->actingAs($siswa)
        ->getJson(route('siswa.exams.review', $attempt))
        ->assertOk()
        ->assertJsonPath('status', 'success');

    // 6. Pengawas resets attempt -> token reusable & attempt removed
    $this->actingAs($pengawas)
        ->post(route('pengawas.exams.reset', [$exam, $siswa]))
        ->assertRedirect();

    expect($token->fresh()->is_used)->toBeFalse()
        ->and(ExamAttempt::find($attempt->id))->toBeNull();
});

test('admin can view and update certificate settings', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::where('email', 'admin@ujian.test')->firstOrFail();

    $this->actingAs($admin)
        ->get(route('admin.certificates.settings'))
        ->assertOk();

    $this->actingAs($admin)
        ->post(route('admin.certificates.settings.update'), [
            'institution_name' => 'SMA Methodist 1 Medan',
            'head_title' => 'Kepala Sekolah',
            'head_name' => 'Drs. Budi Utama',
            'committee_title' => 'Ketua Panitia',
            'committee_name' => 'Siti Rahmawati, M.Pd.',
            'signature_type' => 'basah',
            'use_bg_watermark' => true,
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->get(route('admin.certificates.preview'))
        ->assertOk();
});
