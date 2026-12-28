<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { CheckCircle2, FileText, Sigma } from '@lucide/vue';
import { ref } from 'vue';
import MathText from '@/components/MathText.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Bank Soal (LaTeX)', href: '/guru/questions' },
        ],
    },
});

const props = defineProps<{
    questions: Array<{
        id: number;
        type: string;
        difficulty: string;
        body: string;
        explanation: string | null;
        answer_key_text: string | null;
        default_score: string;
        is_olympiad: boolean;
        subject: { id: number; name: string; code: string; color: string | null };
        author: { id: number; name: string } | null;
        options: Array<{
            id: number;
            label: string;
            body: string;
            is_correct: boolean;
        }>;
    }>;
    subjects: Array<{ id: number; name: string; code: string; color: string | null }>;
    filters: {
        subject: string | number | null;
        type: string | null;
    };
}>();

const selectedSubject = ref(props.filters.subject ? String(props.filters.subject) : '');
const selectedType = ref(props.filters.type ?? '');

function applyFilters(): void {
    router.get(
        '/guru/questions',
        {
            subject: selectedSubject.value || undefined,
            type: selectedType.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}
</script>

<template>
    <div class="flex flex-col gap-6 p-4 sm:p-6">
        <Head title="Bank Soal (LaTeX)" />

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <div
                    class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300"
                >
                    <Sigma class="size-3.5" />
                    Pilihan Ganda &amp; Esai • KaTeX Aktif
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight">
                    Bank Soal
                </h1>
                <p class="text-sm text-muted-foreground">
                    Contoh soal dari database dengan rendering rumus matematika
                    LaTeX secara langsung.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <select
                    v-model="selectedSubject"
                    @change="applyFilters"
                    class="rounded-lg border border-input bg-background px-3 py-2 text-sm"
                >
                    <option value="">Semua Mapel / Bidang</option>
                    <option
                        v-for="subject in subjects"
                        :key="subject.id"
                        :value="String(subject.id)"
                    >
                        {{ subject.name }}
                    </option>
                </select>

                <select
                    v-model="selectedType"
                    @change="applyFilters"
                    class="rounded-lg border border-input bg-background px-3 py-2 text-sm"
                >
                    <option value="">Semua Tipe Soal</option>
                    <option value="multiple_choice">Pilihan Ganda</option>
                    <option value="essay">Esai / Uraian</option>
                </select>
            </div>
        </div>

        <div
            v-if="questions.length === 0"
            class="rounded-xl border border-dashed border-border p-12 text-center text-sm text-muted-foreground"
        >
            Tidak ada soal yang cocok dengan filter yang dipilih.
        </div>

        <div v-else class="space-y-4">
            <article
                v-for="(question, idx) in questions"
                :key="question.id"
                class="rounded-xl border border-sidebar-border/80 bg-card p-5 shadow-xs"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-md bg-muted px-2 py-0.5 text-xs font-bold">
                            #{{ idx + 1 }}
                        </span>
                        <span
                            class="rounded-md px-2 py-0.5 text-xs font-semibold text-white"
                            :style="{
                                backgroundColor: question.subject.color || '#1d4ed8',
                            }"
                        >
                            {{ question.subject.name }}
                        </span>
                        <span
                            class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold"
                            :class="
                                question.type === 'multiple_choice'
                                    ? 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300'
                                    : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'
                            "
                        >
                            {{
                                question.type === 'multiple_choice'
                                    ? 'Pilihan Ganda'
                                    : 'Esai / Uraian'
                            }}
                        </span>
                        <span
                            v-if="question.is_olympiad"
                            class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300"
                        >
                            Olimpiade
                        </span>
                    </div>
                    <div class="text-xs text-muted-foreground">
                        Tingkat: <strong class="capitalize">{{ question.difficulty }}</strong> &bull;
                        Bobot: <strong>{{ question.default_score }}</strong>
                    </div>
                </div>

                <div class="mt-4 text-sm font-medium sm:text-base">
                    <MathText :content="question.body" />
                </div>

                <div
                    v-if="question.type === 'multiple_choice' && question.options.length"
                    class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="opt in question.options"
                        :key="opt.id"
                        class="flex items-center gap-2 rounded-lg border px-3 py-2 text-sm"
                        :class="
                            opt.is_correct
                                ? 'border-emerald-500/60 bg-emerald-50/70 dark:bg-emerald-950/30'
                                : 'border-border bg-muted/20'
                        "
                    >
                        <span class="font-bold">{{ opt.label }}.</span>
                        <MathText :content="opt.body" inline />
                        <CheckCircle2
                            v-if="opt.is_correct"
                            class="ml-auto size-4 shrink-0 text-emerald-600 dark:text-emerald-400"
                        />
                    </div>
                </div>

                <div
                    v-if="question.explanation || question.answer_key_text"
                    class="mt-4 flex items-start gap-2 rounded-lg border border-border/80 bg-muted/30 p-3 text-xs text-muted-foreground"
                >
                    <FileText class="mt-0.5 size-4 shrink-0 text-blue-600 dark:text-blue-400" />
                    <div>
                        <div class="font-semibold text-foreground">
                            {{
                                question.type === 'essay'
                                    ? 'Pedoman Penilaian / Rubrik'
                                    : 'Pembahasan'
                            }}
                        </div>
                        <MathText
                            class="mt-1"
                            :content="
                                question.explanation ??
                                question.answer_key_text ??
                                ''
                            "
                        />
                    </div>
                </div>
            </article>
        </div>
    </div>
</template>
