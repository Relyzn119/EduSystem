<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    CheckCircle2,
    Clock,
    Flag,
    Grid3X3,
} from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import MathText from '@/components/MathText.vue';

const props = defineProps<{
    attempt: {
        id: number;
        exam_title: string;
        exam_type: string;
        subject_name: string;
        duration_minutes: number;
        remaining_seconds: number;
    };
    questions: Array<{
        id: number;
        type: string;
        difficulty: string;
        body: string;
        options: Array<{ id: number; label: string; body: string }>;
        selected_option_id: number | null;
        essay_answer: string | null;
        is_flagged: boolean;
    }>;
}>();

const currentIndex = ref(0);
const remainingSeconds = ref(props.attempt.remaining_seconds);
const isSubmitting = ref(false);
let timerHandle: ReturnType<typeof setInterval> | null = null;

// Answer maps
const selectedOptions = reactive<Record<number, number | null>>({});
const essayAnswers = reactive<Record<number, string>>({});
const flagged = reactive<Record<number, boolean>>({});

props.questions.forEach((q) => {
    selectedOptions[q.id] = q.selected_option_id ?? null;
    essayAnswers[q.id] = q.essay_answer ?? '';
    flagged[q.id] = q.is_flagged;
});

const currentQuestion = computed(() => props.questions[currentIndex.value]);

const formattedTime = computed(() => {
    const hours = Math.floor(remainingSeconds.value / 3600);
    const minutes = Math.floor((remainingSeconds.value % 3600) / 60);
    const seconds = remainingSeconds.value % 60;
    const pad = (n: number) => String(n).padStart(2, '0');
    return hours > 0
        ? `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`
        : `${pad(minutes)}:${pad(seconds)}`;
});

const answeredCount = computed(
    () =>
        props.questions.filter((q) =>
            q.type === 'multiple_choice'
                ? Boolean(selectedOptions[q.id])
                : essayAnswers[q.id].trim().length > 0,
        ).length,
);

function chosenLabel(q: (typeof props.questions)[number]): string | null {
    if (q.type !== 'multiple_choice') {
        return essayAnswers[q.id].trim() ? '✓' : null;
    }
    const found = q.options.find((opt) => opt.id === selectedOptions[q.id]);
    return found?.label ?? null;
}

function submitExam(auto = false): void {
    if (isSubmitting.value) return;
    if (
        !auto &&
        !confirm(
            'Apakah Anda yakin ingin menyelesaikan ujian ini? Jawaban yang sudah dikirim tidak dapat diubah.',
        )
    ) {
        return;
    }

    if (timerHandle) {
        clearInterval(timerHandle);
        timerHandle = null;
    }

    isSubmitting.value = true;

    router.post(`/siswa/exams/${props.attempt.id}/submit`, {
        answers: props.questions.map((q) => ({
            question_id: q.id,
            selected_option_id: selectedOptions[q.id] ?? null,
            essay_answer: essayAnswers[q.id] ?? '',
            is_flagged: Boolean(flagged[q.id]),
        })),
    });
}

onMounted(() => {
    timerHandle = setInterval(() => {
        if (remainingSeconds.value > 0) {
            remainingSeconds.value--;
        } else {
            submitExam(true);
        }
    }, 1000);
});

onBeforeUnmount(() => {
    if (timerHandle) {
        clearInterval(timerHandle);
    }
});
</script>

<template>
    <div class="min-h-screen bg-slate-50 p-4 sm:p-6 dark:bg-slate-950">
        <Head :title="`Ujian: ${attempt.exam_title}`" />

        <div class="mx-auto max-w-7xl space-y-5">
            <!-- Sticky Exam Header & Countdown Timer (Hospital-System LembarUjian style) -->
            <div
                class="sticky top-3 z-30 flex flex-col justify-between gap-4 rounded-2xl border border-sky-200 bg-white/95 p-4 shadow-lg backdrop-blur-md md:flex-row md:items-center md:p-5 dark:border-sky-900 dark:bg-slate-900/95"
            >
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-sky-100 px-3 py-0.5 text-[11px] font-bold text-[#0B2545] uppercase">
                        <span class="size-2 animate-pulse rounded-full bg-[#0284C7]" />
                        Methodist CBT &bull; {{ attempt.subject_name }}
                    </div>
                    <h1 class="mt-1 text-lg font-extrabold tracking-tight sm:text-xl">
                        {{ attempt.exam_title }}
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div
                        class="flex items-center gap-2 rounded-xl border px-4 py-2 font-mono text-sm font-black shadow-xs transition"
                        :class="
                            remainingSeconds < 600
                                ? 'animate-pulse border-rose-400 bg-rose-50 text-rose-700 ring-2 ring-rose-300/60'
                                : 'border-sky-300 bg-sky-50 text-[#0B2545]'
                        "
                    >
                        <Clock class="size-4" />
                        Sisa Waktu: {{ formattedTime }}
                    </div>
                    <span class="rounded-xl border border-border bg-muted px-3 py-2 font-mono text-xs font-bold">
                        Soal {{ currentIndex + 1 }} / {{ questions.length }}
                    </span>
                </div>
            </div>

            <!-- Main Layout: Question Sheet + Navigator Grid -->
            <div class="grid gap-6 lg:grid-cols-12">
                <!-- Question Sheet -->
                <div
                    v-if="currentQuestion"
                    class="flex flex-col justify-between rounded-2xl border border-border bg-card p-6 shadow-sm sm:p-8 lg:col-span-8"
                >
                    <div class="space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-3">
                            <span class="text-xs font-extrabold tracking-wider text-[#0284C7] uppercase">
                                Pertanyaan Nomor {{ currentIndex + 1 }}
                            </span>
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="flagged[currentQuestion.id] = !flagged[currentQuestion.id]"
                                    class="inline-flex items-center gap-1 rounded-full border px-3 py-1 text-[11px] font-bold transition"
                                    :class="
                                        flagged[currentQuestion.id]
                                            ? 'border-amber-400 bg-amber-100 text-amber-900'
                                            : 'border-border bg-background text-muted-foreground hover:bg-muted'
                                    "
                                >
                                    <Flag class="size-3" />
                                    Ragu-ragu
                                </button>
                                <span
                                    v-if="chosenLabel(currentQuestion)"
                                    class="rounded-full bg-emerald-100 px-3 py-1 text-[11px] font-bold text-emerald-800"
                                >
                                    Terjawab ({{ chosenLabel(currentQuestion) }})
                                </span>
                            </div>
                        </div>

                        <div class="text-base font-semibold leading-relaxed sm:text-lg">
                            <MathText :content="currentQuestion.body" />
                        </div>

                        <!-- Multiple Choice Options -->
                        <div v-if="currentQuestion.type === 'multiple_choice'" class="space-y-3 pt-2">
                            <button
                                v-for="opt in currentQuestion.options"
                                :key="opt.id"
                                type="button"
                                @click="selectedOptions[currentQuestion.id] = opt.id"
                                class="flex w-full items-center gap-4 rounded-xl border-2 p-4 text-left transition"
                                :class="
                                    selectedOptions[currentQuestion.id] === opt.id
                                        ? 'border-[#0284C7] bg-[#F0F7FF] text-[#0B2545] shadow-sm dark:bg-sky-950/50 dark:text-sky-100'
                                        : 'border-border bg-background hover:border-sky-300'
                                "
                            >
                                <span
                                    class="flex size-9 shrink-0 items-center justify-center rounded-xl font-mono text-sm font-black transition"
                                    :class="
                                        selectedOptions[currentQuestion.id] === opt.id
                                            ? 'bg-gradient-to-br from-[#0284C7] to-[#0B2545] text-white'
                                            : 'bg-muted text-foreground'
                                    "
                                >
                                    {{ opt.label }}
                                </span>
                                <span class="text-sm font-medium">
                                    <MathText :content="opt.body" inline />
                                </span>
                            </button>
                        </div>

                        <!-- Essay Input -->
                        <div v-else class="space-y-2 pt-2">
                            <label class="text-xs font-bold text-muted-foreground uppercase">
                                Jawaban Esai / Pembuktian (mendukung rumus LaTeX <code>$...$</code>)
                            </label>
                            <textarea
                                v-model="essayAnswers[currentQuestion.id]"
                                rows="6"
                                placeholder="Tuliskan jawaban lengkap Anda di sini..."
                                class="w-full rounded-xl border border-input bg-background p-4 text-sm focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none"
                            />
                            <div
                                v-if="essayAnswers[currentQuestion.id]"
                                class="rounded-xl border border-sky-200 bg-sky-50/50 p-3 text-sm dark:border-sky-900 dark:bg-sky-950/30"
                            >
                                <span class="mb-1 block text-[10px] font-bold text-[#0284C7] uppercase">Pratinjau</span>
                                <MathText :content="essayAnswers[currentQuestion.id]" />
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-border pt-5">
                        <button
                            type="button"
                            :disabled="currentIndex === 0"
                            @click="currentIndex--"
                            class="inline-flex items-center gap-2 rounded-xl border border-border bg-background px-5 py-2.5 text-xs font-bold transition hover:bg-muted disabled:opacity-40"
                        >
                            <ArrowLeft class="size-4" />
                            Sebelumnya
                        </button>

                        <button
                            v-if="currentIndex < questions.length - 1"
                            type="button"
                            @click="currentIndex++"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#0284C7] to-[#0B2545] px-6 py-2.5 text-xs font-bold text-white shadow-sm"
                        >
                            Selanjutnya
                            <ArrowRight class="size-4" />
                        </button>
                        <button
                            v-else
                            type="button"
                            :disabled="isSubmitting"
                            @click="submitExam(false)"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-2.5 text-xs font-bold text-white uppercase shadow-md hover:bg-emerald-700"
                        >
                            <CheckCircle2 class="size-4" />
                            Selesaikan Ujian
                        </button>
                    </div>
                </div>

                <!-- 5-Column Question Navigator Sidebar -->
                <aside class="h-fit space-y-5 rounded-2xl border border-border bg-card p-6 shadow-sm lg:col-span-4">
                    <div class="flex items-center justify-between border-b border-border pb-3">
                        <h2 class="flex items-center gap-2 text-sm font-bold">
                            <Grid3X3 class="size-4 text-[#0284C7]" />
                            Navigasi Nomor Soal
                        </h2>
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 font-mono text-xs font-bold text-emerald-800">
                            {{ answeredCount }} / {{ questions.length }}
                        </span>
                    </div>

                    <div class="grid grid-cols-5 gap-2">
                        <button
                            v-for="(q, idx) in questions"
                            :key="q.id"
                            type="button"
                            @click="currentIndex = idx"
                            class="flex aspect-square flex-col items-center justify-center rounded-xl font-mono text-xs font-bold transition"
                            :class="{
                                'ring-2 ring-[#0284C7] ring-offset-2': currentIndex === idx,
                                'bg-amber-400 text-zinc-900': flagged[q.id],
                                'bg-emerald-500 text-white': !flagged[q.id] && chosenLabel(q),
                                'border border-border bg-background text-foreground hover:bg-muted': !flagged[q.id] && !chosenLabel(q),
                            }"
                        >
                            <span>{{ idx + 1 }}</span>
                            <span v-if="chosenLabel(q)" class="text-[9px] leading-none">
                                {{ chosenLabel(q) }}
                            </span>
                        </button>
                    </div>

                    <div class="space-y-1.5 border-t border-border pt-3 text-xs text-muted-foreground">
                        <div class="flex items-center gap-2">
                            <span class="size-3 rounded bg-emerald-500" /> Sudah Dijawab
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="size-3 rounded bg-amber-400" /> Ragu-ragu
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="size-3 rounded border border-border bg-background" /> Belum Dijawab
                        </div>
                    </div>

                    <button
                        type="button"
                        :disabled="isSubmitting"
                        @click="submitExam(false)"
                        class="w-full rounded-xl bg-emerald-600 py-3 text-xs font-bold tracking-wider text-white uppercase shadow-md transition hover:bg-emerald-700 disabled:opacity-50"
                    >
                        {{ isSubmitting ? 'Menyimpan...' : 'Kirim Semua Jawaban' }}
                    </button>
                </aside>
            </div>
        </div>
    </div>
</template>
