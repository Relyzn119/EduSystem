<?php

namespace App\Http\Controllers;

use App\Enums\QuestionType;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;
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

        return Inertia::render('questions/Index', [
            'questions' => $query->get(),
            'subjects' => Subject::query()->orderBy('name')->get(['id', 'name', 'code', 'color']),
            'filters' => [
                'subject' => $request->input('subject'),
                'type' => $request->input('type'),
            ],
        ]);
    }
}
