<?php

namespace App\Http\Controllers;

use App\Enums\QuestionType;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Subject;
use App\Services\QuestionSelectionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class QuestionBankController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Question::query()
            ->with(['subject:id,name,code,color', 'options:id,question_id,label,body,is_correct,order', 'author:id,name'])
            ->latest();

        if ($request->filled('subject')) {
            $query->where('subject_id', $request->integer('subject'));
        }

        if ($request->filled('type') && in_array($request->string('type')->toString(), [QuestionType::MultipleChoice->value, QuestionType::Essay->value], true)) {
            $query->where('type', $request->string('type')->toString());
        }

        $exams = Exam::query()
            ->with(['subject:id,name,code', 'questions:id'])
            ->orderByDesc('id')
            ->get(['id', 'title', 'type', 'subject_id', 'duration_minutes', 'model_ujian', 'tipe_acak', 'jumlah_soal_acak', 'tingkat_kesulitan_acak']);

        return Inertia::render('questions/Index', [
            'questions' => $query->get(),
            'subjects' => Subject::query()->orderBy('name')->get(['id', 'name', 'code', 'color']),
            'exams' => $exams->map(fn (Exam $exam): array => [
                'id' => $exam->id,
                'title' => $exam->title,
                'type' => $exam->type->value,
                'subject_id' => $exam->subject_id,
                'subject_name' => $exam->subject->name,
                'duration_minutes' => $exam->duration_minutes,
                'model_ujian' => $exam->model_ujian ?? 'manual',
                'tipe_acak' => $exam->tipe_acak ?? 'semua_sama',
                'jumlah_soal_acak' => $exam->jumlah_soal_acak ?? 25,
                'tingkat_kesulitan_acak' => $exam->tingkat_kesulitan_acak ?? 'normal',
                'question_ids' => $exam->questions->pluck('id')->values()->all(),
            ]),
            'filters' => [
                'subject' => $request->input('subject'),
                'type' => $request->input('type'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'type' => ['required', Rule::in([QuestionType::MultipleChoice->value, QuestionType::Essay->value])],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard', 'hots'])],
            'body' => ['required', 'string'],
            'explanation' => ['nullable', 'string'],
            'answer_key_text' => ['nullable', 'string'],
            'default_score' => ['nullable', 'numeric', 'min:0'],
            'is_olympiad' => ['nullable', 'boolean'],
            'options' => ['nullable', 'array'],
            'options.*.label' => ['required_with:options', 'string', 'max:5'],
            'options.*.body' => ['required_with:options', 'string'],
            'correct_option' => ['nullable', 'string', 'max:5'],
        ]);

        $question = Question::create([
            'subject_id' => $validated['subject_id'],
            'created_by' => $request->user()->id,
            'type' => $validated['type'],
            'difficulty' => $validated['difficulty'],
            'body' => $validated['body'],
            'explanation' => $validated['explanation'] ?? null,
            'answer_key_text' => $validated['answer_key_text'] ?? null,
            'default_score' => $validated['default_score'] ?? ($validated['type'] === QuestionType::Essay->value ? 20 : 4),
            'is_olympiad' => (bool) ($validated['is_olympiad'] ?? false),
        ]);

        if ($validated['type'] === QuestionType::MultipleChoice->value && ! empty($validated['options'])) {
            $correctLabel = strtoupper((string) ($validated['correct_option'] ?? 'A'));
            foreach ($validated['options'] as $index => $option) {
                $question->options()->create([
                    'label' => strtoupper($option['label']),
                    'body' => $option['body'],
                    'is_correct' => strtoupper($option['label']) === $correctLabel,
                    'order' => $index + 1,
                ]);
            }
        }

        return back()->with('success', 'Soal berhasil ditambahkan ke Bank Soal!');
    }

    public function updateSelection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
            'selected_ids' => ['required', 'array', 'min:1'],
            'selected_ids.*' => ['integer', 'exists:questions,id'],
        ]);

        $exam = Exam::findOrFail($validated['exam_id']);

        $syncPayload = [];
        foreach (array_values($validated['selected_ids']) as $index => $questionId) {
            $syncPayload[$questionId] = ['order' => $index + 1];
        }

        $exam->questions()->sync($syncPayload);
        $exam->update(['model_ujian' => 'manual']);

        Question::query()->whereIn('id', $validated['selected_ids'])->update(['is_selected' => true]);

        return back()->with('success', count($validated['selected_ids']).' soal berhasil diset ke paket ujian (Pemilihan Manual)!');
    }

    public function processAcakSoal(Request $request, QuestionSelectionService $selector): RedirectResponse
    {
        $validated = $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
            'tipe_acak' => ['required', Rule::in(['per_peserta', 'semua_sama'])],
            'jumlah_soal' => ['required', 'integer', 'min:1'],
            'tingkat_kesulitan' => ['required', Rule::in(['mudah', 'normal', 'sulit'])],
            'scope_subject' => ['nullable', 'boolean'],
        ]);

        $exam = Exam::findOrFail($validated['exam_id']);

        $exam->update([
            'model_ujian' => 'acak',
            'tipe_acak' => $validated['tipe_acak'],
            'jumlah_soal_acak' => (int) $validated['jumlah_soal'],
            'tingkat_kesulitan_acak' => $validated['tingkat_kesulitan'],
        ]);

        if ($validated['tipe_acak'] === 'semua_sama') {
            $subjectId = ! empty($validated['scope_subject']) ? $exam->subject_id : null;
            $pickedIds = $selector->pickRandomQuestionIds(
                (int) $validated['jumlah_soal'],
                $validated['tingkat_kesulitan'],
                $subjectId,
            );

            if ($pickedIds->isEmpty()) {
                return back()->with('error', 'Tidak ada soal yang tersedia di Bank Soal untuk diacak.');
            }

            $syncPayload = [];
            foreach ($pickedIds->values() as $index => $questionId) {
                $syncPayload[$questionId] = ['order' => $index + 1];
            }

            $exam->questions()->sync($syncPayload);

            return back()->with('success', "Berhasil mengacak {$pickedIds->count()} soal untuk paket {$exam->title} (Semua Peserta Sama)!");
        }

        return back()->with('success', "Pengaturan Acak Soal Per Peserta disimpan! Setiap peserta akan menerima kombinasi {$validated['jumlah_soal']} soal unik saat memulai ujian.");
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus dari Bank Soal.');
    }
}
