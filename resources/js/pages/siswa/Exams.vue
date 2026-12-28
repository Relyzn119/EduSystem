<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    Award,
    CheckCircle2,
    KeyRound,
    Lock,
    NotebookText,
    Trophy,
    X,
    XCircle,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import MathText from '@/components/MathText.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Ujian & Sertifikat Saya', href: '/siswa/exams' },
        ],
    },
});

type AttemptItem = {
    id: number;
    exam_id: number;
    status: string;
    total_soal: number;
    jawaban_benar: number;
    jawaban_salah: number;
    jawaban_kosong: number;
    total_score: string | null;
    nomor_sertifikat: string | null;
    submitted_at: string | null;
    exam: {
        id: number;
        title: string;
        type: string;
        duration_minutes: number;
        subject: { id: number; name: string; code: string };
    };
};

const props = defineProps<{
    exams: Array<{
        id: number;
        title: string;
        type: string;
        duration_minutes: number;
        questions_count: number;
        subject: { id: number; name: string; code: string; color: string | null };
        classroom: { id: number; name: string } | null;
        olympiad_round: { id: number; name: string } | null;
    }>;
    attempts: AttemptItem[];
    myTokens: Array<{
        id: number;
        exam_id: number;
        kode_token: string;
        durasi_menit: number;
        is_used: boolean;
    }>;
}>();

const tokenForm = useForm({
    token: '',
    exam_id: '' as string | number,
});

function startExam(): void {
    tokenForm.post('/siswa/exams/start');
}

function quickFillToken(code: string, examId: number): void {
    tokenForm.token = code;
    tokenForm.exam_id = examId;
}

const completedAttempts = computed(() =>
    props.attempts.filter((a) => a.status === 'completed'),
);
const latestCompleted = computed(() => completedAttempts.value[0] ?? null);

// Review Jawaban Modal (adapted from Hospital-System DashboardPeserta.vue)
const showReviewModal = ref(false);
const reviewLoading = ref(false);
const reviewData = ref<{
    exam: { title: string; subject: { name: string } };
    answers: Array<{
        id: number;
        selected_option_id: number | null;
        essay_answer: string | null;
        is_benar: boolean | null;
        question: {
            id: number;
            type: string;
            body: string;
            options: Array<{
                id: number;
                label: string;
                body: string;
                is_correct: boolean;
            }>;
        };
    }>;
} | null>(null);

async function openReview(attemptId: number): Promise<void> {
    reviewLoading.value = true;
    showReviewModal.value = true;
    reviewData.value = null;

    try {
        const response = await fetch(`/siswa/exams/${attemptId}/review`, {
            headers: { Accept: 'application/json' },
        });
        const data = await response.json();
        reviewData.value = data.attempt;
    } finally {
        reviewLoading.value = false;
    }
}
</script>

<template>
    <div class="flex flex-col gap-6 p-4 sm:p-6">
        <Head title="Ujian & Sertifikat Saya" />

        <!-- Top Grid: Input Token & Status Sertifikat (Hospital-System style) -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Box 1: Input Token Masuk Ujian -->
            <div class="rounded-2xl border border-sky-200/80 bg-card p-6 shadow-xs dark:border-sky-900/60">
                <div class="flex items-center gap-2 border-b border-border pb-3">
                    <KeyRound class="size-5 text-[#0284C7]" />
                    <h2 class="text-base font-bold">Akses &amp; Token Ujian</h2>
                </div>
                <p class="mt-3 text-xs leading-relaxed text-muted-foreground">
                    Masukkan <strong>Kode Token Ujian</strong> (6 karakter) dari Pengawas atau Admin untuk membuka lembar pengerjaan ujian.
                </p>

                <form @submit.prevent="startExam" class="mt-5 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold tracking-wider uppercase">
                            Kode Token Ujian
                        </label>
                        <input
                            v-model="tokenForm.token"
                            type="text"
                            required
                            placeholder="CONTOH: MSO27X"
                            class="w-full rounded-xl border border-sky-300 bg-background px-4 py-3.5 text-center font-mono text-xl font-black tracking-[0.25em] uppercase focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none"
                        />
                        <p v-if="tokenForm.errors.token" class="mt-1 text-xs text-rose-600">
                            {{ tokenForm.errors.token }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="tokenForm.processing"
                        class="w-full rounded-xl bg-gradient-to-r from-[#0284C7] to-[#0B2545] py-3.5 text-xs font-bold tracking-wider text-white uppercase shadow-md transition hover:brightness-110 disabled:opacity-50"
                    >
                        {{ tokenForm.processing ? 'Memverifikasi...' : 'Mulai Ujian Sekarang' }}
                    </button>
                </form>

                <!-- Active Personal Tokens -->
                <div v-if="myTokens.length" class="mt-4 border-t border-border pt-3">
                    <div class="text-[11px] font-bold text-muted-foreground">Token Personal Anda:</div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <button
                            v-for="t in myTokens"
                            :key="t.id"
                            type="button"
                            :disabled="t.is_used"
                            @click="quickFillToken(t.kode_token, t.exam_id)"
                            class="rounded-lg border px-2.5 py-1 font-mono text-xs font-bold transition"
                            :class="
                                t.is_used
                                    ? 'cursor-not-allowed border-zinc-300 bg-zinc-100 text-zinc-400 line-through'
                                    : 'border-sky-300 bg-sky-50 text-[#0B2545] hover:bg-sky-100'
                            "
                        >
                            {{ t.kode_token }} ({{ t.durasi_menit }}m)
                        </button>
                    </div>
                </div>
            </div>

            <!-- Box 2: Status E-Sertifikat -->
            <div class="flex flex-col justify-between rounded-2xl border border-sky-200/80 bg-card p-6 shadow-xs dark:border-sky-900/60">
                <div class="flex items-center gap-2 border-b border-border pb-3">
                    <Award class="size-5 text-[#0284C7]" />
                    <h2 class="text-base font-bold">E-Sertifikat Hasil Ujian</h2>
                </div>

                <div v-if="latestCompleted" class="py-4 text-center">
                    <div class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-gradient-to-br from-[#38BDF8] via-[#0284C7] to-[#0B2545] text-white shadow-lg">
                        <Trophy class="size-8" />
                    </div>
                    <h3 class="mt-3 text-lg font-bold text-emerald-700 dark:text-emerald-400">
                        Sertifikat Sudah Terbit!
                    </h3>
                    <p class="mt-0.5 font-mono text-xs font-semibold text-muted-foreground">
                        Nomor: {{ latestCompleted.nomor_sertifikat }}
                    </p>
                    <div class="mt-4 flex flex-wrap justify-center gap-2">
                        <a
                            :href="`/certificates/attempt/${latestCompleted.id}/download`"
                            target="_blank"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#0284C7] to-[#0B2545] px-5 py-3 text-xs font-bold tracking-wider text-white uppercase shadow-md transition hover:brightness-110"
                        >
                            <Award class="size-4" />
                            Cetak / Download Sertifikat
                        </a>
                        <button
                            type="button"
                            @click="openReview(latestCompleted.id)"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-xs font-bold text-[#0B2545] transition hover:bg-sky-100"
                        >
                            <NotebookText class="size-4" />
                            Review Jawaban
                        </button>
                    </div>
                </div>

                <div v-else class="py-6 text-center">
                    <div class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-muted text-muted-foreground">
                        <Lock class="size-7" />
                    </div>
                    <h3 class="mt-3 text-base font-bold">Sertifikat Masih Terkunci</h3>
                    <p class="mx-auto mt-1 max-w-xs text-xs text-muted-foreground">
                        E-Sertifikat otomatis terbuka dan dapat diunduh setelah Anda menyelesaikan ujian.
                    </p>
                </div>
            </div>
        </div>

        <!-- Ringkasan Hasil Ujian Terbaru -->
        <div
            v-if="latestCompleted"
            class="overflow-hidden rounded-2xl border border-emerald-300/70 bg-card shadow-xs"
        >
            <div class="flex items-center justify-between border-b border-emerald-200/70 bg-emerald-50/70 px-6 py-3.5 dark:bg-emerald-950/30">
                <div class="flex items-center gap-2 text-sm font-bold text-emerald-900 dark:text-emerald-200">
                    <CheckCircle2 class="size-4" />
                    Hasil Akhir: {{ latestCompleted.exam.title }}
                </div>
                <span class="rounded-full bg-emerald-600 px-3 py-0.5 text-[11px] font-bold text-white">
                    Selesai
                </span>
            </div>
            <div class="grid gap-4 p-6 text-center md:grid-cols-3">
                <div>
                    <div class="text-xs font-bold text-muted-foreground uppercase">Skor Akhir</div>
                    <div class="mt-1 font-mono text-4xl font-black text-emerald-600 dark:text-emerald-400">
                        {{ latestCompleted.total_score ?? 0 }}
                    </div>
                </div>
                <div class="flex flex-col items-center justify-center gap-2">
                    <div class="flex gap-2 text-xs font-bold">
                        <span class="rounded-lg bg-emerald-100 px-3 py-1 text-emerald-800">
                            Benar: {{ latestCompleted.jawaban_benar }}
                        </span>
                        <span class="rounded-lg bg-rose-100 px-3 py-1 text-rose-800">
                            Salah: {{ latestCompleted.jawaban_salah }}
                        </span>
                        <span class="rounded-lg bg-muted px-3 py-1 text-muted-foreground">
                            Kosong: {{ latestCompleted.jawaban_kosong }}
                        </span>
                    </div>
                    <div class="text-xs text-muted-foreground">Total: {{ latestCompleted.total_soal }} Soal</div>
                </div>
                <div class="flex items-center justify-center">
                    <button
                        type="button"
                        @click="openReview(latestCompleted.id)"
                        class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-sky-50 px-5 py-3 text-xs font-bold text-[#0B2545] hover:bg-sky-100"
                    >
                        <NotebookText class="size-4" />
                        Lihat Review Jawaban
                    </button>
                </div>
            </div>
        </div>

        <!-- Daftar Ujian Tersedia -->
        <div class="rounded-2xl border border-border bg-card p-6 shadow-xs">
            <h2 class="text-base font-bold">Daftar Jadwal Ujian</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div
                    v-for="exam in exams"
                    :key="exam.id"
                    class="flex flex-col justify-between rounded-xl border border-border bg-muted/20 p-4"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span
                                class="rounded-md px-2 py-0.5 text-[10px] font-bold uppercase"
                                :class="
                                    exam.type === 'olympiad'
                                        ? 'bg-sky-100 text-[#0B2545]'
                                        : 'bg-blue-100 text-blue-800'
                                "
                            >
                                {{ exam.type === 'olympiad' ? 'Olimpiade' : 'Ujian Sekolah' }}
                            </span>
                            <span class="text-xs text-muted-foreground">
                                {{ exam.duration_minutes }} menit &bull; {{ exam.questions_count }} soal
                            </span>
                        </div>
                        <h3 class="mt-2 font-bold">{{ exam.title }}</h3>
                        <p class="mt-0.5 text-xs text-muted-foreground">{{ exam.subject.name }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-end gap-2">
                        <template v-for="att in attempts.filter((a) => a.exam_id === exam.id)" :key="att.id">
                            <Link
                                v-if="att.status === 'in_progress'"
                                :href="`/siswa/exams/take/${att.id}`"
                                class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-bold text-white"
                            >
                                Lanjutkan Ujian
                            </Link>
                            <button
                                v-else
                                type="button"
                                @click="openReview(att.id)"
                                class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-bold text-[#0B2545]"
                            >
                                Review ({{ att.total_score }})
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Review Jawaban -->
        <div
            v-if="showReviewModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
        >
            <div class="flex max-h-[85vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-2xl">
                <div class="flex items-center justify-between border-b border-border bg-sky-50/70 px-6 py-4 dark:bg-sky-950/40">
                    <h3 class="text-base font-bold">
                        Review Jawaban {{ reviewData?.exam.title ?? '' }}
                    </h3>
                    <button type="button" @click="showReviewModal = false" class="rounded-lg p-1 hover:bg-muted">
                        <X class="size-5" />
                    </button>
                </div>

                <div class="flex-1 space-y-4 overflow-y-auto p-6">
                    <p v-if="reviewLoading" class="text-center text-sm text-muted-foreground">
                        Memuat review jawaban...
                    </p>
                    <div
                        v-else-if="reviewData"
                        v-for="(ans, idx) in reviewData.answers"
                        :key="ans.id"
                        class="overflow-hidden rounded-xl border"
                        :class="
                            ans.question.type === 'essay'
                                ? 'border-border'
                                : ans.is_benar
                                  ? 'border-emerald-300'
                                  : 'border-rose-300'
                        "
                    >
                        <div
                            class="flex items-center justify-between px-4 py-2 text-xs font-bold"
                            :class="
                                ans.question.type === 'essay'
                                    ? 'bg-muted text-foreground'
                                    : ans.is_benar
                                      ? 'bg-emerald-100 text-emerald-900'
                                      : 'bg-rose-100 text-rose-900'
                            "
                        >
                            <span>Soal No. {{ idx + 1 }}</span>
                            <span v-if="ans.question.type === 'essay'">Esai (Menunggu/Koreksi Guru)</span>
                            <span v-else-if="ans.is_benar" class="inline-flex items-center gap-1">
                                <CheckCircle2 class="size-3.5" /> BENAR
                            </span>
                            <span v-else class="inline-flex items-center gap-1">
                                <XCircle class="size-3.5" /> SALAH
                            </span>
                        </div>

                        <div class="space-y-3 p-4">
                            <MathText :content="ans.question.body" class="text-sm font-semibold" />

                            <div v-if="ans.question.type === 'multiple_choice'" class="grid gap-2 text-xs sm:grid-cols-2">
                                <div
                                    v-for="opt in ans.question.options"
                                    :key="opt.id"
                                    class="flex items-center gap-2 rounded-lg border px-3 py-2"
                                    :class="
                                        opt.is_correct
                                            ? 'border-emerald-400 bg-emerald-50 font-bold text-emerald-900'
                                            : ans.selected_option_id === opt.id
                                              ? 'border-rose-400 bg-rose-50 text-rose-900'
                                              : 'border-border bg-muted/20'
                                    "
                                >
                                    <strong>{{ opt.label }}.</strong>
                                    <MathText :content="opt.body" inline />
                                </div>
                            </div>
                            <div v-else class="rounded-lg bg-muted/40 p-3 text-xs">
                                <strong>Jawaban Anda:</strong> {{ ans.essay_answer || '(Kosong)' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
