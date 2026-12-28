<?php

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Models\Announcement;
use App\Models\OlympiadEvent;
use App\Models\OlympiadRegistration;
use App\Models\Question;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $hostSchool = School::query()
            ->where('is_host', true)
            ->first(['id', 'name', 'city', 'address']);

        $featuredEvent = OlympiadEvent::query()
            ->with([
                'subjects:id,code,name,color',
                'rounds:id,olympiad_event_id,name,round_order,starts_at,ends_at,description',
            ])
            ->withCount('registrations')
            ->where('is_featured', true)
            ->first();

        $events = OlympiadEvent::query()
            ->with('subjects:id,code,name,color')
            ->withCount('registrations')
            ->orderByDesc('is_featured')
            ->orderBy('registration_start')
            ->limit(4)
            ->get();

        $announcements = Announcement::query()
            ->where('is_public', true)
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get(['id', 'title', 'slug', 'category', 'summary', 'is_pinned', 'published_at']);

        $sampleQuestion = Question::query()
            ->with(['subject:id,name,code', 'options:id,question_id,label,body'])
            ->where('is_olympiad', true)
            ->where('type', 'multiple_choice')
            ->first();

        $olympiadFields = Subject::query()
            ->where('is_olympiad_field', true)
            ->get(['id', 'code', 'name', 'description', 'color']);

        $stats = [
            'participants' => max(
                OlympiadRegistration::query()->count(),
                User::query()->whereHas('roles', fn ($query) => $query->where('name', RoleName::Siswa->value))->count(),
            ),
            'schools' => School::query()->count(),
            'events' => OlympiadEvent::query()->count(),
            'fields' => $olympiadFields->count(),
            'questions' => Question::query()->count(),
        ];

        return Inertia::render('Welcome', [
            'hostSchool' => $hostSchool,
            'featuredEvent' => $featuredEvent,
            'events' => $events,
            'olympiadFields' => $olympiadFields,
            'announcements' => $announcements,
            'sampleQuestion' => $sampleQuestion,
            'stats' => $stats,
        ]);
    }
}
