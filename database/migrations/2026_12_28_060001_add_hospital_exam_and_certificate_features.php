<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->boolean('is_selected')->default(false)->after('is_olympiad');
        });

        Schema::table('exams', function (Blueprint $table) {
            $table->string('model_ujian')->default('manual')->after('status');
            $table->string('tipe_acak')->default('semua_sama')->after('model_ujian');
            $table->unsignedInteger('jumlah_soal_acak')->nullable()->after('tipe_acak');
            $table->string('tingkat_kesulitan_acak')->default('normal')->after('jumlah_soal_acak');
        });

        Schema::create('exam_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kode_token', 12)->index();
            $table->unsignedInteger('durasi_menit')->default(60);
            $table->boolean('is_used')->default(false);
            $table->dateTime('used_at')->nullable();
            $table->timestamps();

            $table->unique(['exam_id', 'user_id']);
        });

        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->foreignId('exam_token_id')->nullable()->after('user_id')->constrained('exam_tokens')->nullOnDelete();
            $table->unsignedInteger('duration_minutes')->default(60)->after('started_at');
            $table->unsignedInteger('total_soal')->default(0)->after('status');
            $table->unsignedInteger('jawaban_benar')->default(0)->after('total_soal');
            $table->unsignedInteger('jawaban_salah')->default(0)->after('jawaban_benar');
            $table->unsignedInteger('jawaban_kosong')->default(0)->after('jawaban_salah');
            $table->string('nomor_sertifikat')->nullable()->unique()->after('total_score');
        });

        Schema::table('exam_answers', function (Blueprint $table) {
            $table->boolean('is_benar')->nullable()->after('is_flagged');
        });

        Schema::create('certificate_settings', function (Blueprint $table) {
            $table->id();
            $table->string('institution_name')->default('SMA Methodist 1 Medan');
            $table->string('head_title')->default('Kepala SMA Methodist 1 Medan');
            $table->string('head_name')->default('Dr. Hendra Wijaya, M.Pd.');
            $table->string('committee_title')->default('Ketua Panitia Olimpiade');
            $table->string('committee_name')->default('Siti Rahmawati, M.Pd.');
            $table->string('signature_type')->default('digital');
            $table->boolean('use_bg_watermark')->default(true);
            $table->string('head_signature_path')->nullable();
            $table->string('committee_signature_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_settings');

        Schema::table('exam_answers', function (Blueprint $table) {
            $table->dropColumn('is_benar');
        });

        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('exam_token_id');
            $table->dropColumn([
                'duration_minutes',
                'total_soal',
                'jawaban_benar',
                'jawaban_salah',
                'jawaban_kosong',
                'nomor_sertifikat',
            ]);
        });

        Schema::dropIfExists('exam_tokens');

        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn([
                'model_ujian',
                'tipe_acak',
                'jumlah_soal_acak',
                'tingkat_kesulitan_acak',
            ]);
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn('is_selected');
        });
    }
};
