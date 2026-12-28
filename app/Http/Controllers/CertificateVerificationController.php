<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CertificateVerificationController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:64'],
        ]);

        $code = strtoupper(trim($validated['code']));

        $certificate = Certificate::query()
            ->whereRaw('UPPER(certificate_code) = ?', [$code])
            ->first();

        if (! $certificate || ! $certificate->is_valid) {
            return response()->json([
                'found' => false,
                'message' => 'Sertifikat dengan kode tersebut tidak ditemukan atau tidak berlaku.',
            ], 404);
        }

        return response()->json([
            'found' => true,
            'certificate' => [
                'certificate_code' => $certificate->certificate_code,
                'recipient_name' => $certificate->recipient_name,
                'school_name' => $certificate->school_name,
                'event_title' => $certificate->event_title,
                'subject_name' => $certificate->subject_name,
                'achievement' => $certificate->achievement,
                'issued_at' => $certificate->issued_at->copy()->locale('id')->translatedFormat('d F Y'),
                'is_valid' => $certificate->is_valid,
            ],
        ]);
    }
}
