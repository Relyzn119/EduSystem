<?php

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamToken;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProctorSessionController extends Controller
{
    public function index(): Response
    {
        $exams = Exam::query()
            ->with(['subject:id,name,code', 'classroom:id,name', 'olympiadRound:id,name'])
            ->withCount('questions')
            ->orderByDesc('id')
            ->get();

        $students = User::query()
            ->whereHas('roles', fn ($query) => $query->where('name', RoleName::Siswa->value))
            ->with([
                'school:id,name',
                'classroom:id,name',
                'examTokens' => fn ($query) => $query->latest(),
                'examAttempts' => fn ($query) => $query->with('exam:id,title')->latest(),
            ])
            ->orderBy('name')
            ->get();

        return Inertia::render('pengawas/Sessions', [
            'exams' => $exams,
            'students' => $students,
        ]);
    }

    public function generateToken(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
            'user_id' => ['required', 'exists:users,id'],
            'durasi_menit' => ['required', 'integer', 'min:5', 'max:360'],
        ]);

        $token = ExamToken::updateOrCreate(
            [
                'exam_id' => $validated['exam_id'],
                'user_id' => $validated['user_id'],
            ],
            [
                'kode_token' => strtoupper(Str::random(6)),
                'durasi_menit' => (int) $validated['durasi_menit'],
                'is_used' => false,
                'used_at' => null,
            ],
        );

        return back()->with('success', "Token ujian {$token->kode_token} berhasil dibuat ({$token->durasi_menit} menit)!");
    }

    public function generateSessionToken(Request $request, Exam $exam): RedirectResponse
    {
        $newToken = strtoupper(Str::random(6));
        $exam->update([
            'token' => $newToken,
            'token_expires_at' => now()->addHours(4),
        ]);

        return back()->with('success', "Token sesi bersama untuk {$exam->title} diperbarui: {$newToken}");
    }

    public function resetAttempt(Request $request, Exam $exam, User $user): RedirectResponse
    {
        ExamToken::query()
            ->where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->update([
                'is_used' => false,
                'used_at' => null,
            ]);

        $attempts = ExamAttempt::query()
            ->where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->get();

        foreach ($attempts as $attempt) {
            $attempt->answers()->delete();
            $attempt->violations()->delete();
            $attempt->delete();
        }

        return back()->with('success', "Sesi ujian {$user->name} untuk {$exam->title} berhasil di-reset! Token dapat digunakan ulang.");
    }
}
