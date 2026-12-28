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
        Schema::create('olympiad_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('theme_badge')->nullable();
            $table->dateTime('registration_start');
            $table->dateTime('registration_end');
            $table->dateTime('event_date')->nullable();
            $table->unsignedInteger('quota')->nullable();
            $table->unsignedInteger('fee_amount')->default(0);
            $table->string('status')->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('olympiad_event_subject', function (Blueprint $table) {
            $table->foreignId('olympiad_event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->primary(['olympiad_event_id', 'subject_id']);
        });

        Schema::create('olympiad_rounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('olympiad_event_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('round_order')->default(1);
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('olympiad_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('olympiad_event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            $table->string('registration_code')->unique();
            $table->string('status')->default('pending');
            $table->dateTime('registered_at');
            $table->timestamps();

            $table->unique(['olympiad_event_id', 'user_id', 'subject_id'], 'olympiad_reg_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('olympiad_registrations');
        Schema::dropIfExists('olympiad_rounds');
        Schema::dropIfExists('olympiad_event_subject');
        Schema::dropIfExists('olympiad_events');
    }
};
