<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    Award,
    BookOpenCheck,
    Building2,
    CalendarDays,
    FileQuestion,
    Megaphone,
    MonitorCheck,
    ShieldCheck,
    Sigma,
    Trophy,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import MathText from '@/components/MathText.vue';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const props = defineProps<{
    roles: string[];
    metrics: {
        users: number;
        students: number;
        schools: number;
        subjects: number;
        questions: number;
        exams: number;
        events: number;
        registrations: number;
        certificates: number;
        proctoredExams: number;
        myRegistrations: number;
        myQuestions: number;
    };
    upcomingExams: Array<{
        id: number;
        title: string;
        type: string;
        status: string;
        duration_minutes: number;
        starts_at: string | null;
        token: string | null;
        subject: { id: number; name: string; code: string };
        classroom: { id: number; name: string } | null;
        olympiad_round: { id: number; name: string } | null;
    }>;
    openEvents: Array<{
        id: number;
        title: string;
        status: string;
        quota: number | null;
        registration_end: string;
        registrations_count: number;
    }>;
    announcements: Array<{
        id: number;
        title: string;
        category: string;
        summary: string;
        is_pinned: boolean;
        published_at: string | null;
    }>;
    sampleFormulaQuestion: {
        id: number;
        body: string;
        subject: { id: number; name: string; code: string };
        options: Array<{ id: number; label: string; body: string; is_correct: boolean }>;
    } | null;
}>();

const page = usePage();
const user = computed(() => page.props.auth?.user);

const roleLabels: Record<string, string> = {
    admin: 'Admin',
    guru: 'Guru',
    pengawas: 'Pengawas',
    siswa: 'Siswa / Peserta',
};

const isAdmin = computed(() => props.roles.includes('admin'));
const isGuru = computed(() => props.roles.includes('guru'));
const isPengawas = computed(() => props.roles.includes('pengawas'));

const cards = computed(() => {
    if (isAdmin.value) {
        return [
            {
                label: 'Total Pengguna',
                value: props.metrics.users,
                sub: `${props.metrics.students} siswa / peserta`,
                icon: Users,
                tone: 'text-blue-700 bg-blue-50 dark:bg-blue-950 dark:text-blue-300',
            },
            {
                label: 'Sekolah Terdaftar',
                value: props.metrics.schools,
                sub: 'Host + lintas sekolah',
                icon: Building2,
                tone: 'text-indigo-700 bg-indigo-50 dark:bg-indigo-950 dark:text-indigo-300',
            },
            {
                label: 'Event Olimpiade',
                value: props.metrics.events,
                sub: `${props.metrics.registrations} pendaftar`,
                icon: Trophy,
                tone: 'text-amber-700 bg-amber-50 dark:bg-amber-950 dark:text-amber-300',
            },
            {
                label: 'Bank Soal & Ujian',
                value: props.metrics.questions,
                sub: `${props.metrics.exams} paket ujian`,
                icon: FileQuestion,
                tone: 'text-emerald-700 bg-emerald-50 dark:bg-emerald-950 dark:text-emerald-300',
            },
        ];
    }

    if (isGuru.value) {
        return [
            {
                label: 'Soal Buatan Saya',
                value: props.metrics.myQuestions,
                sub: `${props.metrics.questions} total di sistem`,
                icon: FileQuestion,
                tone: 'text-blue-700 bg-blue-50 dark:bg-blue-950 dark:text-blue-300',
            },
            {
                label: 'Paket Ujian',
                value: props.metrics.exams,
                sub: 'Sekolah & olimpiade',
                icon: BookOpenCheck,
                tone: 'text-indigo-700 bg-indigo-50 dark:bg-indigo-950 dark:text-indigo-300',
            },
            {
                label: 'Sesi Pengawas',
                value: props.metrics.proctoredExams,
                sub: isPengawas.value ? 'Multi-role aktif' : 'Tidak ditugaskan',
                icon: MonitorCheck,
                tone: 'text-emerald-700 bg-emerald-50 dark:bg-emerald-950 dark:text-emerald-300',
            },
            {
                label: 'Event Olimpiade',
                value: props.metrics.events,
                sub: `${props.metrics.registrations} pendaftar`,
                icon: Trophy,
                tone: 'text-amber-700 bg-amber-50 dark:bg-amber-950 dark:text-amber-300',
            },
        ];
    }

    if (isPengawas.value) {
        return [
            {
                label: 'Sesi Ditugaskan',
                value: props.metrics.proctoredExams,
                sub: 'Siap dipantau',
                icon: MonitorCheck,
                tone: 'text-emerald-700 bg-emerald-50 dark:bg-emerald-950 dark:text-emerald-300',
            },
            {
                label: 'Total Ujian Sistem',
                value: props.metrics.exams,
                sub: 'Sekolah & olimpiade',
                icon: BookOpenCheck,
                tone: 'text-blue-700 bg-blue-50 dark:bg-blue-950 dark:text-blue-300',
            },
            {
                label: 'Total Peserta',
                value: props.metrics.students,
                sub: 'Internal & eksternal',
                icon: Users,
                tone: 'text-indigo-700 bg-indigo-50 dark:bg-indigo-950 dark:text-indigo-300',
            },
            {
                label: 'Sekolah Asal',
                value: props.metrics.schools,
                sub: 'Terdaftar di sistem',
                icon: Building2,
                tone: 'text-amber-700 bg-amber-50 dark:bg-amber-950 dark:text-amber-300',
            },
        ];
    }

    return [
        {
            label: 'Olimpiade Diikuti',
            value: props.metrics.myRegistrations,
            sub: 'Terdaftar aktif',
            icon: Trophy,
            tone: 'text-amber-700 bg-amber-50 dark:bg-amber-950 dark:text-amber-300',
        },
        {
            label: 'Event Dibuka',
            value: props.openEvents.length,
            sub: 'Terbuka lintas sekolah',
            icon: CalendarDays,
            tone: 'text-blue-700 bg-blue-50 dark:bg-blue-950 dark:text-blue-300',
        },
        {
            label: 'Jadwal Ujian',
            value: props.metrics.exams,
            sub: 'Ujian & penyisihan',
            icon: BookOpenCheck,
            tone: 'text-emerald-700 bg-emerald-50 dark:bg-emerald-950 dark:text-emerald-300',
        },
        {
            label: 'Sertifikat Sistem',
            value: props.metrics.certificates,
            sub: 'Terverifikasi publik',
            icon: Award,
            tone: 'text-indigo-700 bg-indigo-50 dark:bg-indigo-950 dark:text-indigo-300',
        },
    ];
});

function formatDate(dateString: string | null): string {
    if (!dateString) {
        return 'Belum dijadwalkan';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(new Date(dateString));
}
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-6 p-4 sm:p-6">
        <Head title="Dashboard" />

        <!-- Welcome Banner -->
        <div
            class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200 bg-gradient-to-r from-slate-900 via-blue-950 to-indigo-950 p-6 text-white shadow-sm sm:flex-row sm:items-center dark:border-slate-800"
        >
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        v-for="role in roles"
                        :key="role"
                        class="inline-flex items-center gap-1 rounded-full bg-amber-400/20 px-2.5 py-0.5 text-[11px] font-semibold text-amber-300 ring-1 ring-amber-400/30"
                    >
                        <ShieldCheck class="size-3" />
                        {{ roleLabels[role] ?? role }}
                    </span>
                    <span
                        v-if="roles.length > 1"
                        class="rounded-full bg-emerald-400/20 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-200"
                    >
                        Multi-Role Aktif
                    </span>
                </div>
                <h1 class="mt-3 text-xl font-bold sm:text-2xl">
                    Selamat datang, {{ user?.name }}
                </h1>
                <p class="mt-1 text-sm text-blue-100/80">
                    {{
                        user?.school?.name ??
                        'SMA Negeri 1 Cendekia Nusantara'
                    }}
                    <span v-if="user?.classroom">
                        &bull; Kelas {{ user.classroom.name }}
                    </span>
                    <span v-else-if="user?.is_internal === false">
                        &bull; Peserta Eksternal
                    </span>
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Link
                    v-if="isAdmin || isGuru"
                    href="/guru/questions"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400 px-4 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-amber-300"
                >
                    <Sigma class="size-4" />
                    Buka Bank Soal
                </Link>
                <Link
                    v-else-if="isPengawas"
                    href="/pengawas/sessions"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400 px-4 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-amber-300"
                >
                    <MonitorCheck class="size-4" />
                    Pantau Sesi
                </Link>
                <Link
                    v-else
                    href="/siswa/olympiads"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400 px-4 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-amber-300"
                >
                    <Trophy class="size-4" />
                    Lihat Olimpiade
                </Link>
            </div>
        </div>

        <!-- KPI Grid -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div
                v-for="card in cards"
                :key="card.label"
                class="rounded-xl border border-sidebar-border/80 bg-card p-5 shadow-xs"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-muted-foreground">
                            {{ card.label }}
                        </p>
                        <p class="mt-2 text-2xl font-bold tracking-tight">
                            {{ card.value }}
                        </p>
                        <p class="mt-1 text-xs text-muted-foreground">
                            {{ card.sub }}
                        </p>
                    </div>
                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-lg"
                        :class="card.tone"
                    >
                        <component :is="card.icon" class="size-5" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid gap-6 lg:grid-cols-12">
            <!-- Upcoming Exams -->
            <div
                class="rounded-xl border border-sidebar-border/80 bg-card p-5 lg:col-span-7"
            >
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold">
                        Jadwal Ujian &amp; Babak Terdekat
                    </h2>
                    <Link
                        :href="isAdmin || isGuru ? '/guru/exams' : '/siswa/exams'"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 hover:underline dark:text-blue-400"
                    >
                        Lihat semua
                        <ArrowRight class="size-3.5" />
                    </Link>
                </div>

                <div class="mt-4 space-y-3">
                    <div
                        v-for="exam in upcomingExams"
                        :key="exam.id"
                        class="flex flex-col justify-between gap-3 rounded-lg border border-border bg-muted/30 p-4 sm:flex-row sm:items-center"
                    >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="rounded-md px-2 py-0.5 text-[10px] font-bold uppercase"
                                    :class="
                                        exam.type === 'olympiad'
                                            ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'
                                            : 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300'
                                    "
                                >
                                    {{
                                        exam.type === 'olympiad'
                                            ? 'Olimpiade'
                                            : 'Ujian Sekolah'
                                    }}
                                </span>
                                <span class="text-xs font-medium text-muted-foreground">
                                    {{ exam.subject.name }}
                                    <template v-if="exam.classroom">
                                        &bull; {{ exam.classroom.name }}
                                    </template>
                                    <template v-else-if="exam.olympiad_round">
                                        &bull; {{ exam.olympiad_round.name }}
                                    </template>
                                </span>
                            </div>
                            <div class="mt-1 text-sm font-semibold">
                                {{ exam.title }}
                            </div>
                            <div class="mt-0.5 text-xs text-muted-foreground">
                                {{ formatDate(exam.starts_at) }} &bull;
                                {{ exam.duration_minutes }} menit
                            </div>
                        </div>

                        <div
                            v-if="(isAdmin || isGuru || isPengawas) && exam.token"
                            class="shrink-0 rounded-lg border border-border bg-background px-3 py-1.5 text-center"
                        >
                            <div class="text-[10px] text-muted-foreground">
                                Token
                            </div>
                            <div class="font-mono text-sm font-bold tracking-wider">
                                {{ exam.token }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Announcements & Formula Preview -->
            <div class="flex flex-col gap-6 lg:col-span-5">
                <div
                    class="rounded-xl border border-sidebar-border/80 bg-card p-5"
                >
                    <div class="flex items-center gap-2">
                        <Megaphone class="size-4 text-blue-600 dark:text-blue-400" />
                        <h2 class="text-sm font-bold">Pengumuman Terbaru</h2>
                    </div>
                    <div class="mt-4 space-y-3">
                        <div
                            v-for="item in announcements"
                            :key="item.id"
                            class="rounded-lg border border-border/80 bg-muted/20 p-3"
                        >
                            <div class="flex items-center gap-2">
                                <span
                                    v-if="item.is_pinned"
                                    class="rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300"
                                >
                                    PIN
                                </span>
                                <span class="text-xs font-semibold">
                                    {{ item.title }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-muted-foreground">
                                {{ item.summary }}
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    v-if="sampleFormulaQuestion"
                    class="rounded-xl border border-sidebar-border/80 bg-card p-5"
                >
                    <div class="flex items-center gap-2">
                        <Sigma class="size-4 text-amber-600 dark:text-amber-400" />
                        <h2 class="text-sm font-bold">
                            Pratinjau Soal LaTeX / KaTeX
                        </h2>
                    </div>
                    <div class="mt-3 text-sm">
                        <MathText :content="sampleFormulaQuestion.body" />
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span
                            v-for="opt in sampleFormulaQuestion.options"
                            :key="opt.id"
                            class="inline-flex items-center gap-1 rounded-md border border-border bg-muted/40 px-2 py-1 text-xs"
                        >
                            <strong>{{ opt.label }}.</strong>
                            <MathText :content="opt.body" inline />
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
