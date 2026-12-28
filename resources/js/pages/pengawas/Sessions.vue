<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Award, KeyRound, RefreshCw, RotateCcw, ShieldCheck } from '@lucide/vue';
import { computed, ref } from 'vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Sesi, Token & Reset Ujian', href: '/pengawas/sessions' },
        ],
    },
});

const props = defineProps<{
    exams: Array<{
        id: number;
        title: string;
        type: string;
        duration_minutes: number;
        token: string | null;
        questions_count: number;
        subject: { id: number; name: string };
        classroom: { id: number; name: string } | null;
        olympiad_round: { id: number; name: string } | null;
    }>;
    students: Array<{
        id: number;
        name: string;
        email: string;
        school: { id: number; name: string } | null;
        classroom: { id: number; name: string } | null;
        exam_tokens: Array<{
            id: number;
            exam_id: number;
            kode_token: string;
            durasi_menit: number;
            is_used: boolean;
        }>;
        exam_attempts: Array<{
            id: number;
            exam_id: number;
            status: string;
            total_score: string | null;
            jawaban_benar: number;
            jawaban_salah: number;
            nomor_sertifikat: string | null;
        }>;
    }>;
}>();

const selectedExamId = ref<number>(props.exams[0]?.id ?? 0);
const durasiMenit = ref<number>(60);

const selectedExam = computed(
    () => props.exams.find((e) => e.id === selectedExamId.value) ?? null,
);

function getTokenFor(student: (typeof props.students)[number]) {
    return student.exam_tokens.find((t) => t.exam_id === selectedExamId.value) ?? null;
}

function getAttemptFor(student: (typeof props.students)[number]) {
    return student.exam_attempts.find((a) => a.exam_id === selectedExamId.value) ?? null;
}

function generatePersonalToken(userId: number): void {
    if (!selectedExamId.value) return;
    router.post(
        '/pengawas/tokens',
        {
            exam_id: selectedExamId.value,
            user_id: userId,
            durasi_menit: durasiMenit.value,
        },
        { preserveScroll: true },
    );
}

function refreshSharedToken(): void {
    if (!selectedExamId.value) return;
    router.post(
        `/pengawas/exams/${selectedExamId.value}/session-token`,
        {},
        { preserveScroll: true },
    );
}

function resetStudentExam(userId: number, userName: string): void {
    if (!selectedExamId.value) return;
    if (!confirm(`Reset sesi ujian untuk ${userName}? Nilai lama akan dihapus dan token dapat dipakai ulang.`)) {
        return;
    }
    router.post(
        `/pengawas/exams/${selectedExamId.value}/users/${userId}/reset`,
        {},
        { preserveScroll: true },
    );
}
</script>

<template>
    <div class="flex flex-col gap-6 p-4 sm:p-6">
        <Head title="Sesi, Token & Monitoring Ujian" />

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <div class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-[#0284C7] dark:bg-sky-950 dark:text-sky-300">
                    <ShieldCheck class="size-3.5" />
                    Kontrol Pengawas • Token &amp; Reset Sesi
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight">
                    Manajemen Token &amp; Peserta Ujian
                </h1>
                <p class="text-sm text-muted-foreground">
                    Terbitkan token unik 6 karakter per peserta, perbarui token sesi bersama, pantau status pengerjaan, dan lakukan reset ujian jika diperlukan.
                </p>
            </div>
        </div>

        <!-- Exam Picker & Shared Session Token -->
        <div
            v-if="selectedExam"
            class="grid gap-4 rounded-2xl border border-sky-200/80 bg-card p-5 shadow-xs md:grid-cols-12 md:items-center dark:border-sky-900/60"
        >
            <div class="md:col-span-5">
                <label class="mb-1 block text-[11px] font-bold tracking-wider text-muted-foreground uppercase">
                    Pilih Paket Ujian
                </label>
                <select
                    v-model="selectedExamId"
                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm font-semibold"
                >
                    <option v-for="exam in exams" :key="exam.id" :value="exam.id">
                        {{ exam.title }} ({{ exam.questions_count }} soal)
                    </option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="mb-1 block text-[11px] font-bold tracking-wider text-muted-foreground uppercase">
                    Durasi (Menit)
                </label>
                <input
                    v-model.number="durasiMenit"
                    type="number"
                    min="5"
                    max="360"
                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm font-mono font-bold"
                />
            </div>

            <div class="flex items-center justify-between gap-3 rounded-xl border border-sky-200 bg-sky-50/70 px-4 py-2.5 md:col-span-5 dark:border-sky-900 dark:bg-sky-950/30">
                <div>
                    <div class="text-[10px] font-bold tracking-wider text-[#0284C7] uppercase">
                        Token Sesi Bersama
                    </div>
                    <div class="font-mono text-xl font-black tracking-widest text-[#0B2545] dark:text-sky-100">
                        {{ selectedExam.token || '------' }}
                    </div>
                </div>
                <button
                    type="button"
                    @click="refreshSharedToken"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#0B2545] px-3 py-2 text-xs font-bold text-white transition hover:bg-[#0284C7]"
                >
                    <RefreshCw class="size-3.5" />
                    Acak Ulang
                </button>
            </div>
        </div>

        <!-- Participant Table -->
        <div class="overflow-hidden rounded-2xl border border-border bg-card shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-border bg-muted/50 text-xs font-bold tracking-wider text-muted-foreground uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Peserta / Asal Sekolah</th>
                            <th class="px-5 py-3.5">Token Personal</th>
                            <th class="px-5 py-3.5">Status Ujian</th>
                            <th class="px-5 py-3.5">Nilai</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="student in students" :key="student.id" class="hover:bg-muted/20">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold">{{ student.name }}</div>
                                <div class="text-xs text-muted-foreground">
                                    {{ student.school?.name ?? '-' }}
                                    <span v-if="student.classroom">&bull; {{ student.classroom.name }}</span>
                                </div>
                            </td>

                            <td class="px-5 py-3.5">
                                <template v-if="getTokenFor(student)">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1 font-mono text-xs font-black tracking-wider"
                                        :class="
                                            getTokenFor(student)?.is_used
                                                ? 'border-zinc-300 bg-zinc-100 text-zinc-500 line-through dark:border-zinc-700 dark:bg-zinc-800'
                                                : 'border-sky-300 bg-sky-50 text-[#0B2545] dark:border-sky-700 dark:bg-sky-950 dark:text-sky-200'
                                        "
                                    >
                                        {{ getTokenFor(student)?.kode_token }}
                                    </span>
                                    <div class="mt-0.5 text-[10px] text-muted-foreground">
                                        {{ getTokenFor(student)?.durasi_menit }} menit
                                    </div>
                                </template>
                                <span v-else class="text-xs text-muted-foreground">Belum dibuat</span>
                            </td>

                            <td class="px-5 py-3.5">
                                <span
                                    v-if="getAttemptFor(student)?.status === 'completed'"
                                    class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300"
                                >
                                    Selesai
                                </span>
                                <span
                                    v-else-if="getAttemptFor(student)?.status === 'in_progress'"
                                    class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300"
                                >
                                    Mengerjakan
                                </span>
                                <span
                                    v-else
                                    class="rounded-full bg-muted px-2.5 py-0.5 text-xs font-semibold text-muted-foreground"
                                >
                                    Belum Mulai
                                </span>
                            </td>

                            <td class="px-5 py-3.5 font-mono text-sm font-bold">
                                <template v-if="getAttemptFor(student)?.status === 'completed'">
                                    {{ getAttemptFor(student)?.total_score ?? 0 }}
                                    <div class="text-[10px] font-sans font-normal text-muted-foreground">
                                        {{ getAttemptFor(student)?.jawaban_benar }}B / {{ getAttemptFor(student)?.jawaban_salah }}S
                                    </div>
                                </template>
                                <span v-else class="text-muted-foreground">-</span>
                            </td>

                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        @click="generatePersonalToken(student.id)"
                                        class="inline-flex items-center gap-1 rounded-lg bg-[#0284C7] px-3 py-1.5 text-xs font-bold text-white transition hover:bg-[#0E4D8A]"
                                    >
                                        <KeyRound class="size-3.5" />
                                        Generate Token
                                    </button>
                                    <a
                                        v-if="getAttemptFor(student)?.status === 'completed'"
                                        :href="`/certificates/attempt/${getAttemptFor(student)?.id}/download`"
                                        target="_blank"
                                        class="inline-flex items-center gap-1 rounded-lg border border-sky-200 bg-sky-50 px-2.5 py-1.5 text-xs font-bold text-[#0B2545] transition hover:bg-sky-100"
                                    >
                                        <Award class="size-3.5" />
                                        Sertifikat
                                    </a>
                                    <button
                                        v-if="getAttemptFor(student)"
                                        type="button"
                                        @click="resetStudentExam(student.id, student.name)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100"
                                    >
                                        <RotateCcw class="size-3.5" />
                                        Reset
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
