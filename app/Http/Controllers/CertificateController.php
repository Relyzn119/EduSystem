<?php

namespace App\Http\Controllers;

use App\Models\CertificateSetting;
use App\Models\ExamAttempt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class CertificateController extends Controller
{
    public function settings(): Response
    {
        $setting = CertificateSetting::current();

        return Inertia::render('admin/CertificateSettings', [
            'setting' => $setting,
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:255'],
            'head_title' => ['required', 'string', 'max:255'],
            'head_name' => ['required', 'string', 'max:255'],
            'committee_title' => ['required', 'string', 'max:255'],
            'committee_name' => ['required', 'string', 'max:255'],
            'signature_type' => ['required', 'in:digital,basah'],
            'use_bg_watermark' => ['nullable'],
            'head_signature' => ['nullable', 'file', 'mimes:jpeg,png,jpg,svg', 'max:2048'],
            'committee_signature' => ['nullable', 'file', 'mimes:jpeg,png,jpg,svg', 'max:2048'],
        ]);

        $setting = CertificateSetting::current();
        $setting->institution_name = $validated['institution_name'];
        $setting->head_title = $validated['head_title'];
        $setting->head_name = $validated['head_name'];
        $setting->committee_title = $validated['committee_title'];
        $setting->committee_name = $validated['committee_name'];
        $setting->signature_type = $validated['signature_type'];
        $setting->use_bg_watermark = filter_var($request->input('use_bg_watermark', true), FILTER_VALIDATE_BOOLEAN);

        $uploadDir = public_path('uploads/ttd');
        if (! File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        if ($request->hasFile('head_signature')) {
            $file = $request->file('head_signature');
            $fileName = 'ttd_kepala_'.time().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $setting->head_signature_path = 'uploads/ttd/'.$fileName;
        }

        if ($request->hasFile('committee_signature')) {
            $file = $request->file('committee_signature');
            $fileName = 'ttd_panitia_'.time().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $setting->committee_signature_path = 'uploads/ttd/'.$fileName;
        }

        $setting->save();

        return back()->with('success', 'Pengaturan sertifikat berhasil diperbarui!');
    }

    public function downloadAttempt(Request $request, ExamAttempt $attempt): SymfonyResponse|HttpResponse
    {
        $user = $request->user();
        $isStaff = $user->hasAnyRole(['admin', 'guru', 'pengawas']);

        abort_unless($attempt->user_id === $user->id || $isStaff, 403);
        abort_unless($attempt->status === 'completed', 403, 'Sertifikat belum tersedia karena ujian belum selesai.');

        $attempt->load(['user.school', 'exam.subject']);
        $setting = CertificateSetting::current();

        $data = [
            'participantName' => strtoupper($attempt->user->name),
            'schoolName' => $attempt->user->school?->name ?? $setting->institution_name,
            'eventTitle' => strtoupper($attempt->exam->title),
            'subjectName' => $attempt->exam->subject->name,
            'certificateCode' => $attempt->nomor_sertifikat ?: sprintf('CERT/OLM/%s/%04d', date('Ym'), $attempt->id),
            'roleLabel' => 'PESERTA',
            'score' => $attempt->total_score,
            'issuedDate' => ($attempt->submitted_at ?? now())->copy()->locale('id')->translatedFormat('d F Y'),
            'setting' => $setting,
            'isPdf' => class_exists(Pdf::class),
        ];

        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $attempt->user->name);

        if (class_exists(Pdf::class)) {
            $pdf = Pdf::loadView('pdf.sertifikat', $data)->setPaper('a4', 'landscape');

            return $pdf->download("Sertifikat_{$safeName}.pdf");
        }

        return response()->view('pdf.sertifikat', $data);
    }

    public function previewSample(): SymfonyResponse|HttpResponse
    {
        $setting = CertificateSetting::current();

        $data = [
            'participantName' => 'RAKA MAHENDRA',
            'schoolName' => 'SMAN 3 Bandung',
            'eventTitle' => 'METHODIST SCIENCE OLYMPIAD 2027',
            'subjectName' => 'Matematika',
            'certificateCode' => 'CERT/OLM/'.date('Ym').'/PREVIEW',
            'roleLabel' => 'PESERTA',
            'score' => 92.5,
            'issuedDate' => now()->locale('id')->translatedFormat('d F Y'),
            'setting' => $setting,
            'isPdf' => class_exists(Pdf::class),
        ];

        if (class_exists(Pdf::class)) {
            $pdf = Pdf::loadView('pdf.sertifikat', $data)->setPaper('a4', 'landscape');

            return $pdf->stream('Preview_Sertifikat_Methodist.pdf');
        }

        return response()->view('pdf.sertifikat', $data);
    }
}
