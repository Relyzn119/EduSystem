<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sertifikat - {{ $setting->institution_name }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, Georgia, serif;
            text-align: center;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #0b2545;
            position: relative;
            width: 100%;
            height: 100%;
        }

        .print-toolbar {
            display: flex;
            justify-content: center;
            gap: 12px;
            padding: 12px;
            background: #0b2545;
            color: #ffffff;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 13px;
        }
        .print-toolbar button {
            background: #38bdf8;
            color: #0b2545;
            border: none;
            padding: 8px 18px;
            border-radius: 999px;
            font-weight: 700;
            cursor: pointer;
        }
        @media print {
            .print-toolbar {
                display: none !important;
            }
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        .cert-sheet {
            position: relative;
            width: 297mm;
            min-height: 209mm;
            margin: 0 auto;
            background: #ffffff;
            overflow: hidden;
        }

        /* Watermark background */
        .watermark-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }
        .watermark-frame {
            position: absolute;
            top: 18px;
            right: 18px;
            bottom: 18px;
            left: 18px;
            border: 2px solid #bae6fd;
        }
        .watermark-logo {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 340px;
            height: 340px;
            margin-left: -170px;
            margin-top: -170px;
            opacity: 0.05;
        }

        /* Decorative header stripe (Methodist Navy & Sky Blue) */
        .header-bar-container {
            position: relative;
            z-index: 2;
            width: 100%;
            padding-top: 26px;
            margin-bottom: 22px;
        }
        .header-stripe {
            background-color: #0b2545;
            height: 38px;
            width: 100%;
            border-top: 3px solid #38bdf8;
            border-bottom: 3px solid #d4af37;
        }
        .header-logo-wrapper {
            position: absolute;
            top: 8px;
            left: 50%;
            margin-left: -42px;
            width: 84px;
            height: 84px;
            background: #ffffff;
            border: 3px solid #0284c7;
            border-radius: 50%;
            padding: 8px;
            z-index: 10;
        }
        .header-logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .content-container {
            position: relative;
            z-index: 2;
            padding: 0 60px;
            margin-top: 38px;
        }

        .cert-institution {
            font-size: 13px;
            letter-spacing: 3px;
            color: #0284c7;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .cert-title {
            font-size: 46px;
            font-weight: bold;
            letter-spacing: 4px;
            color: #0b2545;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .cert-code {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            font-weight: bold;
            color: #0e4d8a;
            letter-spacing: 1px;
            margin-bottom: 14px;
        }

        .cert-diberikan {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 20px;
            font-style: italic;
            color: #334155;
            margin-bottom: 8px;
        }

        .peserta-nama {
            font-size: 34px;
            font-weight: bold;
            color: #0b2545;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 6px 0 4px 0;
        }

        .peserta-school {
            font-size: 15px;
            color: #475569;
            margin-bottom: 14px;
        }

        .partisipasi-label {
            font-size: 17px;
            color: #334155;
            margin-bottom: 3px;
        }

        .partisipasi-role {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #0284c7;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .pelatihan-nama {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1.5px;
            color: #0b2545;
            margin-bottom: 18px;
            text-transform: uppercase;
        }

        .footer-stripe-container {
            width: 100%;
            margin: 10px 0 12px 0;
        }
        .footer-stripe {
            background-color: #0b2545;
            height: 22px;
            width: 100%;
            border-top: 3px solid #38bdf8;
            border-bottom: 3px solid #d4af37;
        }

        .tanggal-pelaksanaan {
            font-size: 15px;
            color: #334155;
            margin-bottom: 18px;
        }

        .signature-table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
        }
        .sig-title {
            font-size: 15px;
            font-weight: bold;
            color: #0b2545;
            margin-bottom: 4px;
        }
        .sig-image-box {
            height: 62px;
            margin: 2px 0;
        }
        .sig-image-box img {
            max-height: 58px;
            width: auto;
        }
        .sig-name {
            font-size: 15px;
            font-weight: bold;
            color: #0b2545;
            display: inline-block;
            border-top: 1px solid #94a3b8;
            padding-top: 4px;
            min-width: 220px;
        }
    </style>
</head>
<body>
    @if(empty($isPdf))
        <div class="print-toolbar">
            <span>Mode Cetak Browser (A4 Landscape) — Aktifkan "Background graphics" saat menyimpan PDF</span>
            <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    @endif

    @php
        $logoPath = public_path('images/logo-mark.png');
        $logoBase64 = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : '';

        $useBgWatermark = isset($setting->use_bg_watermark) ? (bool) $setting->use_bg_watermark : true;
        $tipeTtd = $setting->signature_type ?? 'digital';

        $headSigBase64 = '';
        if ($tipeTtd === 'digital') {
            if (!empty($setting->head_signature_path) && file_exists(public_path($setting->head_signature_path))) {
                $ext = pathinfo($setting->head_signature_path, PATHINFO_EXTENSION);
                $mime = ($ext === 'svg') ? 'image/svg+xml' : 'image/' . $ext;
                $headSigBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents(public_path($setting->head_signature_path)));
            } else {
                $headSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 70" width="160" height="56"><path d="M 20,48 C 22,25 28,15 32,28 C 36,42 35,55 40,46 C 45,35 48,25 54,40 C 58,48 62,32 68,36 C 74,40 78,48 84,42 C 90,36 94,44 100,38 M 25,40 L 90,36 M 68,40 C 85,35 110,30 135,28 C 145,27 155,30 160,32" fill="none" stroke="#0b2545" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                $headSigBase64 = 'data:image/svg+xml;base64,' . base64_encode($headSvg);
            }
        }

        $committeeSigBase64 = '';
        if ($tipeTtd === 'digital') {
            if (!empty($setting->committee_signature_path) && file_exists(public_path($setting->committee_signature_path))) {
                $ext = pathinfo($setting->committee_signature_path, PATHINFO_EXTENSION);
                $mime = ($ext === 'svg') ? 'image/svg+xml' : 'image/' . $ext;
                $committeeSigBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents(public_path($setting->committee_signature_path)));
            } else {
                $committeeSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 70" width="160" height="56"><path d="M 18,38 C 22,18 32,12 30,32 C 28,45 38,22 44,35 C 48,42 50,25 56,32 C 62,38 68,26 76,34 C 82,38 88,28 96,36 C 104,42 112,32 122,38 C 130,44 140,34 150,36 M 65,52 C 75,54 90,55 98,52" fill="none" stroke="#0b2545" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                $committeeSigBase64 = 'data:image/svg+xml;base64,' . base64_encode($committeeSvg);
            }
        }
    @endphp

    <div class="cert-sheet">
        @if($useBgWatermark)
            <div class="watermark-container">
                <div class="watermark-frame"></div>
                @if(!empty($logoBase64))
                    <img class="watermark-logo" src="{{ $logoBase64 }}" alt="Watermark">
                @endif
            </div>
        @endif

        <div class="header-bar-container">
            <div class="header-stripe"></div>
            <div class="header-logo-wrapper">
                @if(!empty($logoBase64))
                    <img class="header-logo-img" src="{{ $logoBase64 }}" alt="Logo">
                @endif
            </div>
        </div>

        <div class="content-container">
            <div class="cert-institution">{{ $setting->institution_name }}</div>
            <div class="cert-title">SERTIFIKAT</div>
            <div class="cert-code">Nomor: {{ $certificateCode }}</div>

            <div class="cert-diberikan">Diberikan Kepada :</div>
            <div class="peserta-nama">{{ $participantName }}</div>
            <div class="peserta-school">{{ $schoolName }}</div>

            <div class="partisipasi-label">Atas Partisipasinya Sebagai :</div>
            <div class="partisipasi-role">{{ $roleLabel ?? 'PESERTA' }}</div>
            <div class="pelatihan-nama">{{ $eventTitle }}</div>

            <div class="footer-stripe-container">
                <div class="footer-stripe"></div>
            </div>

            <div class="tanggal-pelaksanaan">
                Bidang {{ $subjectName }} &bull; Diselenggarakan pada tanggal {{ $issuedDate }}
            </div>

            <table class="signature-table">
                <tr>
                    <td>
                        <div class="sig-title">{{ $setting->head_title }}</div>
                        <div class="sig-image-box">
                            @if($tipeTtd === 'digital' && !empty($headSigBase64))
                                <img src="{{ $headSigBase64 }}" alt="TTD Kepala Sekolah">
                            @endif
                        </div>
                        <div class="sig-name">{{ $setting->head_name }}</div>
                    </td>
                    <td>
                        <div class="sig-title">{{ $setting->committee_title }}</div>
                        <div class="sig-image-box">
                            @if($tipeTtd === 'digital' && !empty($committeeSigBase64))
                                <img src="{{ $committeeSigBase64 }}" alt="TTD Ketua Panitia">
                            @endif
                        </div>
                        <div class="sig-name">{{ $setting->committee_name }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
