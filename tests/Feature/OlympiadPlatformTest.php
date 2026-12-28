<?php

use App\Enums\RoleName;
use App\Models\Certificate;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('landing page loads seeded olympiad data for guests', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Welcome')
            ->has('featuredEvent')
            ->has('events', 2)
            ->has('olympiadFields', 5)
            ->has('announcements', 3)
            ->has('sampleQuestion')
            ->has('stats')
        );
});

test('public certificate verification returns valid certificate', function () {
    Certificate::create([
        'certificate_code' => 'OLM-TEST-9001',
        'recipient_name' => 'Alya Putri',
        'school_name' => 'SMAN 2 Bandung',
        'event_title' => 'Methodist Science Olympiad 2027',
        'subject_name' => 'Matematika',
        'achievement' => 'Juara 1 — Medali Emas',
        'issued_at' => '2026-12-01',
        'is_valid' => true,
    ]);

    $response = $this->getJson(route('certificates.verify', ['code' => 'olm-test-9001']));

    $response->assertOk()
        ->assertJson([
            'found' => true,
            'certificate' => [
                'certificate_code' => 'OLM-TEST-9001',
                'recipient_name' => 'Alya Putri',
                'school_name' => 'SMAN 2 Bandung',
                'is_valid' => true,
            ],
        ]);
});

test('public certificate verification returns 404 for unknown code', function () {
    $response = $this->getJson(route('certificates.verify', ['code' => 'INVALID-CODE']));

    $response->assertNotFound()
        ->assertJson([
            'found' => false,
        ]);
});

test('multi-role guru and pengawas can access both areas but not admin', function () {
    $this->seed(DatabaseSeeder::class);

    $guruPengawas = User::where('email', 'guru@ujian.test')->firstOrFail();

    expect($guruPengawas->hasRole(RoleName::Guru->value))->toBeTrue()
        ->and($guruPengawas->hasRole(RoleName::Pengawas->value))->toBeTrue();

    $this->actingAs($guruPengawas)
        ->get(route('guru.questions'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('questions/Index')
            ->has('questions', 4)
        );

    $this->actingAs($guruPengawas)
        ->get(route('pengawas.sessions'))
        ->assertOk();

    $this->actingAs($guruPengawas)
        ->get(route('admin.users'))
        ->assertForbidden();
});

test('newly registered public user receives siswa role', function () {
    $this->post(route('register.store'), [
        'name' => 'Peserta Baru',
        'email' => 'peserta.baru@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('dashboard', absolute: false));

    $user = User::where('email', 'peserta.baru@example.com')->firstOrFail();

    expect($user->hasRole(RoleName::Siswa->value))->toBeTrue()
        ->and($user->is_internal)->toBeFalse();
});

test('siswa cannot access admin, guru, or pengawas routes', function () {
    $this->seed(DatabaseSeeder::class);

    $siswa = User::where('email', 'siswa@ujian.test')->firstOrFail();

    $this->actingAs($siswa)->get(route('siswa.exams'))->assertOk();
    $this->actingAs($siswa)->get(route('siswa.olympiads'))->assertOk();
    $this->actingAs($siswa)->get(route('guru.questions'))->assertForbidden();
    $this->actingAs($siswa)->get(route('pengawas.sessions'))->assertForbidden();
    $this->actingAs($siswa)->get(route('admin.users'))->assertForbidden();
});
