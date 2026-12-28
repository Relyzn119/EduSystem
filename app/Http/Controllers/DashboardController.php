<?php

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Models\Announcement;
use App\Models\Certificate;
use App\Models\Exam;
use App\Models\OlympiadEvent;
use App\Models\OlympiadRegistration;
use App\Models\Question;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        $roles = $user->getRoleNames()->values()->all();

        $upcomingExams = Exam::query()
            ->with(['subject:id,name,code', 'classroom:id,name', 'olympiadRound:id,name'])
            ->orderBy('starts_at')
            ->limit(5)
            ->get();

        $openEvents = OlympiadEvent::query()
            ->withCount('registrations')
            ->whereIn('status', ['open', 'ongoing'])
            ->orderBy('registration_end')
            ->limit(4)
            ->get();

        $announcements = Announcement::query()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get(['id', 'title', 'category', 'summary', 'is_pinned', 'published_at']);

        $metrics = [
            'users' => User::query()->count(),
            'students' => User::query()->whereHas('roles', fn ($query) => $query->where('name', RoleName::Siswa->value))->count(),
            'schools' => School::query()->count(),
            'subjects' => Subject::query()->count(),
            'questions' => Question::query()->count(),
            'exams' => Exam::query()->count(),
            'events' => OlympiadEvent::query()->count(),
            'registrations' => OlympiadRegistration::query()->count(),
            'certificates' => Certificate::query()->count(),
            'proctoredExams' => $user->proctoredExams()->count(),
            'myRegistrations' => $user->olympiadRegistrations()->count(),
            'myQuestions' => $user->questions()->count(),
        ];

        $sampleFormulaQuestion = Question::query()
            ->with(['subject:id,name,code', 'options:id,question_id,label,body,is_correct'])
            ->where('type', 'multiple_choice')
            ->first();

        return Inertia::render('Dashboard', [
            'roles' => $roles,
            'metrics' => $metrics,
            'upcomingExams' => $upcomingExams,
            'openEvents' => $openEvents,
            'announcements' => $announcements,
            'sampleFormulaQuestion' => $sampleFormulaQuestion,
        ]);
    }
}
