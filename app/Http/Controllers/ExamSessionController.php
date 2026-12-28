<?php

namespace App\Http\Controllers;

use App\Enums\ExamType;
use App\Enums\QuestionType;
use App\Models\Certificate;
use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\ExamToken;
use App\Models\Question;
use App\Services\QuestionSelectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExamSessionController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $exams = Exam::query()
            ->with(['subject:id,name,code,color', 'classroom:id,name', 'olympiadRound:id,name'])
            ->withCount('questions')
            ->orderBy('starts_at')
            ->get();

        $attempts = ExamAttempt::query()
            ->with(['exam:id,title,type,subject_id,duration_minutes,show_result_immediately', 'exam.subject:id,name,code'])
            ->where('user_id', $user->id)
            ->latest('id')
            ->get();

        $myTokens = ExamToken::query()
            ->where('user_id', $user->id)
            ->get(['id', 'exam_id', 'kode_token', 'durasi_menit', 'is_used']);

        return Inertia::render('siswa/Exams', [
            'exams' => $exams,
            'attempts' => $attempts,
            'myTokens' => $myTokens,
        ]);
    }

    public function start(Request $request, QuestionSelectionService $selector): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:20'],
            'exam_id' => ['nullable', 'exists:exams,id'],
        ]);

        $user = $request->user();
        $tokenInput = strtoupper(trim($validated['token']));

        // 1. Cek Token Personal (seperti Hospital-System)
        $personalToken = ExamToken::query()
            ->where('user_id', $user->id)
            ->where('kode_token', $tokenInput)
            ->when(! empty($validated['exam_id']), fn ($q) => $q->where('exam_id', $validated['exam_id']))
            ->first();

        $exam = null;
        $durationMinutes = 60;

        if ($personalToken) {
            if ($personalToken->is_used) {
                $existingInProgress = ExamAttempt::query()
                    ->where('exam_id', $personalToken->exam_id)
                    ->where('user_id', $user->id)
                    ->where('status', 'in_progress')
                    ->first();

                if ($existingInProgress) {
                    return redirect()->route('siswa.exams.take', $existingInProgress);
                }

                return back()->with('error', 'Kode Token ini sudah pernah digunakan untuk ujian! Hubungi Pengawas/Admin untuk reset ujian.');
            }

            $exam = Exam::findOrFail($personalToken->exam_id);
            $durationMinutes = $personalToken->durasi_menit ?: $exam->duration_minutes;
        } else {
            // 2. Fallback: Cek Token Sesi Bersama pada tabel exams
            $exam = Exam::query()
                ->whereRaw('UPPER(token) = ?', [$tokenInput])
                ->when(! empty($validated['exam_id']), fn ($q) => $q->where('id', $validated['exam_id']))
                ->first();

            if (! $exam) {
                return back()->with('error', 'Kode Token tidak ditemukan atau tidak sesuai!');
            }

            $durationMinutes = $exam->duration_minutes ?: 60;
        }

        // Cek apakah sudah pernah menyelesaikan ujian ini
        $existingAttempt = ExamAttempt::query()
            ->where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingAttempt) {
            if ($existingAttempt->status === 'completed') {
                return back()->with('error', 'Anda telah menyelesaikan ujian ini. Hubungi Admin/Pengawas jika diperlukan reset ujian.');
            }

            return redirect()->route('siswa.exams.take', $existingAttempt);
        }

        // Pilih soal sesuai model_ujian (manual vs acak semua_sama vs acak per_peserta)
        if ($exam->model_ujian === 'acak' && $exam->tipe_acak === 'per_peserta') {
            $pickedIds = $selector->pickRandomQuestionIds(
                $exam->jumlah_soal_acak ?: max(1, $exam->questions()->count()),
                $exam->tingkat_kesulitan_acak ?: 'normal',
                $exam->subject_id,
            );
            $questions = Question::query()->whereIn('id', $pickedIds)->inRandomOrder()->get();
        } else {
            $questions = $exam->questions()->get();
        }

        if ($questions->isEmpty()) {
            return back()->with('error', 'Admin/Guru belum menentukan soal untuk paket ujian ini.');
        }

        if ($personalToken) {
            $personalToken->update([
                'is_used' => true,
                'used_at' => now(),
            ]);
        }

        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => $user->id,
            'exam_token_id' => $personalToken?->id,
            'started_at' => now(),
            'duration_minutes' => $durationMinutes,
            'status' => 'in_progress',
            'total_soal' => $questions->count(),
        ]);

        foreach ($questions as $question) {
            ExamAnswer::create([
                'exam_attempt_id' => $attempt->id,
                'question_id' => $question->id,
            ]);
        }

        return redirect()->route('siswa.exams.take', $attempt);
    }

    public function take(Request $request, ExamAttempt $attempt): Response|RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        if ($attempt->status === 'completed') {
            return redirect()->route('siswa.exams')->with('success', 'Ujian ini sudah selesai dikerjakan.');
        }

        $attempt->load([
            'exam:id,title,type,subject_id,duration_minutes,shuffle_options',
            'exam.subject:id,name,code',
            'answers.question.options:id,question_id,label,body,order',
        ]);

        $elapsedSeconds = (int) now()->diffInSeconds($attempt->started_at, true);
        $totalSeconds = max(60, ($attempt->duration_minutes ?: 60) * 60);
        $remainingSeconds = max(0, $totalSeconds - $elapsedSeconds);

        $questionsPayload = $attempt->answers->map(function (ExamAnswer $answer): array {
            $question = $answer->question;

            return [
                'id' => $question->id,
                'type' => $question->type->value,
                'difficulty' => $question->difficulty,
                'body' => $question->body,
                'options' => $question->options->map(fn ($opt): array => [
                    'id' => $opt->id,
                    'label' => $opt->label,
                    'body' => $opt->body,
                ])->values()->all(),
                'selected_option_id' => $answer->selected_option_id,
                'essay_answer' => $answer->essay_answer,
                'is_flagged' => (bool) $answer->is_flagged,
            ];
        })->values()->all();

        return Inertia::render('exams/Take', [
            'attempt' => [
                'id' => $attempt->id,
                'exam_title' => $attempt->exam->title,
                'exam_type' => $attempt->exam->type->value,
                'subject_name' => $attempt->exam->subject->name,
                'duration_minutes' => $attempt->duration_minutes,
                'remaining_seconds' => $remainingSeconds,
            ],
            'questions' => $questionsPayload,
        ]);
    }

    public function submit(Request $request, ExamAttempt $attempt): RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        if ($attempt->status === 'completed') {
            return redirect()->route('siswa.exams');
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*.question_id' => ['required', 'integer'],
            'answers.*.selected_option_id' => ['nullable', 'integer'],
            'answers.*.essay_answer' => ['nullable', 'string'],
            'answers.*.is_flagged' => ['nullable', 'boolean'],
        ]);

        $attempt->load(['exam.subject', 'user.school', 'answers.question.options']);

        $submittedMap = collect($validated['answers'] ?? [])->keyBy('question_id');

        $benar = 0;
        $salah = 0;
        $kosong = 0;
        $multipleChoiceCount = 0;

        foreach ($attempt->answers as $answer) {
            $question = $answer->question;
            $item = $submittedMap->get($question->id);

            $selectedOptionId = $item['selected_option_id'] ?? null;
            $essayAnswer = $item['essay_answer'] ?? null;
            $isFlagged = (bool) ($item['is_flagged'] ?? false);

            if ($question->type === QuestionType::MultipleChoice) {
                $multipleChoiceCount++;
                $chosenOption = $selectedOptionId
                    ? $question->options->firstWhere('id', $selectedOptionId)
                    : null;

                if (! $chosenOption) {
                    $kosong++;
                    $isBenar = false;
                    $score = (float) $attempt->exam->score_empty;
                } elseif ($chosenOption->is_correct) {
                    $benar++;
                    $isBenar = true;
                    $score = (float) $attempt->exam->score_correct;
                } else {
                    $salah++;
                    $isBenar = false;
                    $score = (float) $attempt->exam->score_wrong;
                }

                $answer->update([
                    'selected_option_id' => $chosenOption?->id,
                    'is_flagged' => $isFlagged,
                    'is_benar' => $isBenar,
                    'score' => $score,
                ]);
            } else {
                $answer->update([
                    'essay_answer' => $essayAnswer,
                    'is_flagged' => $isFlagged,
                    'is_benar' => null,
                ]);
            }
        }

        // Hitung nilai akhir:
        // - Untuk ujian sekolah/standard: skala 0-100 seperti Hospital-System
        // - Untuk olimpiade: pakai skor benar/salah/kosong dikonversi tetap rapi
        if ($attempt->exam->type === ExamType::Olympiad) {
            $totalScore = ($benar * (float) $attempt->exam->score_correct)
                + ($salah * (float) $attempt->exam->score_wrong)
                + ($kosong * (float) $attempt->exam->score_empty);
        } else {
            $denominator = $multipleChoiceCount > 0 ? $multipleChoiceCount : max(1, $attempt->total_soal);
            $totalScore = round(($benar / $denominator) * 100, 2);
        }

        $certCode = sprintf('CERT/OLM/%s/%04d', date('Ym'), $attempt->id);

        $attempt->update([
            'jawaban_benar' => $benar,
            'jawaban_salah' => $salah,
            'jawaban_kosong' => $kosong,
            'total_score' => $totalScore,
            'nomor_sertifikat' => $certCode,
            'submitted_at' => now(),
            'status' => 'completed',
        ]);

        // Daftarkan otomatis ke tabel certificates agar dapat diverifikasi di Landing Page!
        Certificate::firstOrCreate(
            ['certificate_code' => $certCode],
            [
                'user_id' => $attempt->user_id,
                'recipient_name' => $attempt->user->name,
                'school_name' => $attempt->user->school?->name ?? 'SMA Methodist 1 Medan',
                'olympiad_event_id' => $attempt->exam->olympiadRound?->olympiad_event_id,
                'event_title' => $attempt->exam->title,
                'subject_name' => $attempt->exam->subject->name,
                'achievement' => 'Peserta Ujian / Olimpiade',
                'issued_at' => now()->toDateString(),
                'is_valid' => true,
            ],
        );

        return redirect()->route('siswa.exams')->with('success', "Ujian berhasil diselesaikan! Skor Anda: {$totalScore}. E-Sertifikat sudah terbit.");
    }

    public function review(Request $request, ExamAttempt $attempt): JsonResponse
    {
        $user = $request->user();
        $isStaff = $user->hasAnyRole(['admin', 'guru', 'pengawas']);

        abort_unless($attempt->user_id === $user->id || $isStaff, 403);
        abort_unless($attempt->status === 'completed', 403, 'Review hanya tersedia setelah ujian selesai.');

        $attempt->load([
            'exam:id,title,type,subject_id',
            'exam.subject:id,name',
            'user:id,name,email',
            'answers.question.options:id,question_id,label,body,is_correct,order',
        ]);

        return response()->json([
            'status' => 'success',
            'attempt' => $attempt,
        ]);
    }
}
