<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    CheckCircle2,
    FileText,
    ListChecks,
    Plus,
    Shuffle,
    Sigma,
    Trash2,
    X,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import MathText from '@/components/MathText.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Bank Soal & Metode Ujian', href: '/guru/questions' },
        ],
    },
});

type ExamItem = {
    id: number;
    title: string;
    type: string;
    subject_id: number;
    subject_name: string;
    duration_minutes: number;
    model_ujian: 'manual' | 'acak';
    tipe_acak: 'semua_sama' | 'per_peserta';
    jumlah_soal_acak: number;
    tingkat_kesulitan_acak: 'mudah' | 'normal' | 'sulit';
    question_ids: number[];
};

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
        is_selected: boolean;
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
    exams: ExamItem[];
    filters: {
        subject: string | number | null;
        type: string | null;
    };
}>();

const selectedSubject = ref(props.filters.subject ? String(props.filters.subject) : '');
const selectedType = ref(props.filters.type ?? '');

const activeExamId = ref<number | null>(props.exams[0]?.id ?? null);
const activeExam = computed<ExamItem | null>(
    () => props.exams.find((e) => e.id === activeExamId.value) ?? null,
);

// Selection & Randomization State (Hospital-System Model 1 & Model 2)
const selectionMode = ref<'manual' | 'acak'>(activeExam.value?.model_ujian ?? 'manual');
const selectedIds = ref<number[]>([...(activeExam.value?.question_ids ?? [])]);
const acakForm = useForm({
    exam_id: activeExamId.value ?? 0,
    tipe_acak: activeExam.value?.tipe_acak ?? 'semua_sama',
    jumlah_soal: activeExam.value?.jumlah_soal_acak ?? 25,
    tingkat_kesulitan: activeExam.value?.tingkat_kesulitan_acak ?? 'normal',
    scope_subject: false,
});

watch(activeExam, (exam) => {
    if (!exam) return;
    selectionMode.value = exam.model_ujian;
    selectedIds.value = [...exam.question_ids];
    acakForm.exam_id = exam.id;
    acakForm.tipe_acak = exam.tipe_acak;
    acakForm.jumlah_soal = exam.jumlah_soal_acak;
    acakForm.tingkat_kesulitan = exam.tingkat_kesulitan_acak;
});

function toggleQuestionSelection(id: number): void {
    const idx = selectedIds.value.indexOf(id);
    if (idx === -1) {
        selectedIds.value.push(id);
    } else {
        selectedIds.value.splice(idx, 1);
    }
}

function saveManualSelection(): void {
    if (!activeExamId.value || selectedIds.value.length === 0) return;
    router.post(
        '/guru/questions/select',
        {
            exam_id: activeExamId.value,
            selected_ids: selectedIds.value,
        },
        { preserveScroll: true },
    );
}

function saveRandomSetting(): void {
    if (!activeExamId.value) return;
    acakForm.exam_id = activeExamId.value;
    acakForm.post('/guru/questions/randomize', { preserveScroll: true });
}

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

function deleteQuestion(id: number): void {
    if (!confirm('Yakin ingin menghapus soal ini dari Bank Soal?')) return;
    router.delete(`/guru/questions/${id}`, { preserveScroll: true });
}

// Create Question Modal
const showCreateModal = ref(false);
const createForm = useForm({
    subject_id: props.subjects[0]?.id ?? 0,
    type: 'multiple_choice' as 'multiple_choice' | 'essay',
    difficulty: 'medium' as 'easy' | 'medium' | 'hard' | 'hots',
    body: '',
    explanation: '',
    answer_key_text: '',
    default_score: 4,
    is_olympiad: true,
    correct_option: 'A',
    options: [
        { label: 'A', body: '' },
        { label: 'B', body: '' },
        { label: 'C', body: '' },
        { label: 'D', body: '' },
    ],
});

function submitCreateQuestion(): void {
    createForm.post('/guru/questions', {
        preserveScroll: true,
        onSuccess: () => {
            showCreateModal.value = false;
            createForm.reset('body', 'explanation', 'answer_key_text');
            createForm.options = [
                { label: 'A', body: '' },
                { label: 'B', body: '' },
                { label: 'C', body: '' },
                { label: 'D', body: '' },
            ];
        },
    });
}
</script>

<template>
    <div class="flex flex-col gap-6 p-4 sm:p-6">
        <Head title="Bank Soal & Metode Ujian" />

        <!-- Header -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <div
                    class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-[#0284C7] dark:bg-sky-950 dark:text-sky-300"
                >
                    <Sigma class="size-3.5" />
                    Pilihan Ganda &amp; Esai • KaTeX Aktif
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight">
                    Bank Soal &amp; Metode Pemilihan Ujian
                </h1>
                <p class="text-sm text-muted-foreground">
                    Kelola soal serta atur metode pemilihan soal: <strong>Manual</strong> atau
                    <strong>Acak Berdasarkan Tingkat Kesulitan</strong> (semua sama / per peserta).
                </p>
            </div>

            <button
                type="button"
                @click="showCreateModal = true"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#0284C7] to-[#0B2545] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:brightness-110"
            >
                <Plus class="size-4" />
                Tambah Soal Baru
            </button>
        </div>

        <!-- Panel Konfigurasi Metode Ujian (Hospital-System Model 1 & Model 2) -->
        <div
            v-if="exams.length"
            class="rounded-2xl border border-sky-200/80 bg-card p-5 shadow-xs dark:border-sky-900/60"
        >
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex flex-col gap-1.5 sm:flex-row sm:items-center sm:gap-3">
                    <label class="text-xs font-bold tracking-wider text-muted-foreground uppercase">
                        Paket Ujian Aktif:
                    </label>
                    <select
                        v-model="activeExamId"
                        class="rounded-lg border border-input bg-background px-3 py-2 text-sm font-semibold"
                    >
                        <option v-for="exam in exams" :key="exam.id" :value="exam.id">
                            {{ exam.title }} ({{ exam.question_ids.length }} soal)
                        </option>
                    </select>
                </div>

                <div class="flex rounded-xl border border-border bg-muted/40 p-1">
                    <button
                        type="button"
                        @click="selectionMode = 'manual'"
                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition"
                        :class="
                            selectionMode === 'manual'
                                ? 'bg-[#0B2545] text-white shadow-xs'
                                : 'text-muted-foreground hover:text-foreground'
                        "
                    >
                        <ListChecks class="size-3.5" />
                        Model 1: Pilih Manual
                    </button>
                    <button
                        type="button"
                        @click="selectionMode = 'acak'"
                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition"
                        :class="
                            selectionMode === 'acak'
                                ? 'bg-[#0284C7] text-white shadow-xs'
                                : 'text-muted-foreground hover:text-foreground'
                        "
                    >
                        <Shuffle class="size-3.5" />
                        Model 2: Acak Soal
                    </button>
                </div>
            </div>

            <!-- Model 1: Manual Bar -->
            <div
                v-if="selectionMode === 'manual'"
                class="mt-4 flex flex-col justify-between gap-3 rounded-xl border border-border bg-muted/20 p-4 sm:flex-row sm:items-center"
            >
                <div class="text-xs text-muted-foreground">
                    Centang soal yang diinginkan pada daftar di bawah, lalu klik simpan.
                    Terpilih saat ini:
                    <strong class="text-foreground">{{ selectedIds.length }} soal</strong>
                    <span v-if="activeExam?.model_ujian === 'manual'" class="ml-2 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                        Aktif: Manual
                    </span>
                </div>
                <button
                    type="button"
                    :disabled="selectedIds.length === 0"
                    @click="saveManualSelection"
                    class="rounded-lg bg-[#0B2545] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#0E4D8A] disabled:opacity-40"
                >
                    Simpan {{ selectedIds.length }} Soal Terpilih
                </button>
            </div>

            <!-- Model 2: Acak Soal Form -->
            <form
                v-else
                @submit.prevent="saveRandomSetting"
                class="mt-4 grid gap-4 rounded-xl border border-sky-200/70 bg-sky-50/50 p-4 md:grid-cols-12 md:items-end dark:border-sky-900/60 dark:bg-sky-950/20"
            >
                <div class="md:col-span-3">
                    <label class="mb-1 block text-[11px] font-bold uppercase text-muted-foreground">
                        Tipe Pengacakan
                    </label>
                    <select
                        v-model="acakForm.tipe_acak"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    >
                        <option value="semua_sama">Semua Peserta Soal Sama</option>
                        <option value="per_peserta">Acak Unik Per Peserta</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold uppercase text-muted-foreground">
                        Jumlah Soal
                    </label>
                    <input
                        v-model.number="acakForm.jumlah_soal"
                        type="number"
                        min="1"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />
                </div>

                <div class="md:col-span-3">
                    <label class="mb-1 block text-[11px] font-bold uppercase text-muted-foreground">
                        Proporsi Kesulitan
                    </label>
                    <select
                        v-model="acakForm.tingkat_kesulitan"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    >
                        <option value="mudah">Mudah (50% / 30% / 20%)</option>
                        <option value="normal">Normal (50% Sedang / 30% Sulit)</option>
                        <option value="sulit">Sulit (50% Sulit / 30% Sedang)</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="flex items-center gap-2 text-xs font-medium">
                        <input
                            v-model="acakForm.scope_subject"
                            type="checkbox"
                            class="size-4 rounded border-input accent-[#0284C7]"
                        />
                        Hanya mapel ujian
                    </label>
                </div>

                <div class="md:col-span-2">
                    <button
                        type="submit"
                        :disabled="acakForm.processing"
                        class="w-full rounded-lg bg-[#0284C7] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#0E4D8A] disabled:opacity-50"
                    >
                        Proses Acak
                    </button>
                </div>
            </form>
        </div>

        <!-- Filters -->
        <div class="flex flex-wrap gap-2">
            <select
                v-model="selectedSubject"
                @change="applyFilters"
                class="rounded-lg border border-input bg-background px-3 py-2 text-sm"
            >
                <option value="">Semua Mapel / Bidang</option>
                <option v-for="subject in subjects" :key="subject.id" :value="String(subject.id)">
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

        <!-- Questions List -->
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
                class="rounded-xl border bg-card p-5 shadow-xs transition"
                :class="
                    selectionMode === 'manual' && selectedIds.includes(question.id)
                        ? 'border-[#0284C7] ring-2 ring-[#0284C7]/20'
                        : 'border-sidebar-border/80'
                "
            >
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <input
                            v-if="selectionMode === 'manual'"
                            type="checkbox"
                            :checked="selectedIds.includes(question.id)"
                            @change="toggleQuestionSelection(question.id)"
                            class="size-4 cursor-pointer rounded border-input accent-[#0284C7]"
                            title="Pilih untuk paket ujian"
                        />
                        <span class="rounded-md bg-muted px-2 py-0.5 text-xs font-bold">
                            #{{ idx + 1 }}
                        </span>
                        <span
                            class="rounded-md px-2 py-0.5 text-xs font-semibold text-white"
                            :style="{ backgroundColor: question.subject.color || '#0284C7' }"
                        >
                            {{ question.subject.name }}
                        </span>
                        <span
                            class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold"
                            :class="
                                question.type === 'multiple_choice'
                                    ? 'bg-sky-100 text-[#0B2545] dark:bg-sky-950 dark:text-sky-300'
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
                    <div class="flex items-center gap-3 text-xs text-muted-foreground">
                        <span>
                            Tingkat: <strong class="capitalize">{{ question.difficulty }}</strong>
                            &bull; Bobot: <strong>{{ question.default_score }}</strong>
                        </span>
                        <button
                            type="button"
                            @click="deleteQuestion(question.id)"
                            class="rounded-md p-1 text-rose-500 transition hover:bg-rose-50 dark:hover:bg-rose-950/40"
                            title="Hapus soal"
                        >
                            <Trash2 class="size-4" />
                        </button>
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
                    <FileText class="mt-0.5 size-4 shrink-0 text-[#0284C7]" />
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
                            :content="question.explanation ?? question.answer_key_text ?? ''"
                        />
                    </div>
                </div>
            </article>
        </div>

        <!-- Modal Tambah Soal -->
        <div
            v-if="showCreateModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
        >
            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-border bg-card p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-border pb-3">
                    <h2 class="text-lg font-bold">Tambah Soal Baru (Dukungan LaTeX)</h2>
                    <button type="button" @click="showCreateModal = false" class="rounded-lg p-1 hover:bg-muted">
                        <X class="size-5" />
                    </button>
                </div>

                <form @submit.prevent="submitCreateQuestion" class="mt-4 space-y-4">
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold">Mata Pelajaran</label>
                            <select v-model="createForm.subject_id" class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm">
                                <option v-for="s in subjects" :key="s.id" :value="s.id">{{ s.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold">Tipe Soal</label>
                            <select v-model="createForm.type" class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm">
                                <option value="multiple_choice">Pilihan Ganda</option>
                                <option value="essay">Esai / Uraian</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold">Tingkat Kesulitan</label>
                            <select v-model="createForm.difficulty" class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm">
                                <option value="easy">Mudah</option>
                                <option value="medium">Sedang / Normal</option>
                                <option value="hard">Sulit</option>
                                <option value="hots">HOTS</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold">
                            Pertanyaan (gunakan <code>$...$</code> atau <code>$$...$$</code> untuk rumus LaTeX)
                        </label>
                        <textarea
                            v-model="createForm.body"
                            rows="3"
                            required
                            placeholder="Contoh: Tentukan nilai dari $\int_0^1 x^2\,dx$..."
                            class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                        />
                        <div v-if="createForm.body" class="mt-2 rounded-lg border border-sky-200 bg-sky-50/50 p-3 text-sm dark:border-sky-900 dark:bg-sky-950/30">
                            <span class="mb-1 block text-[10px] font-bold tracking-wider text-[#0284C7] uppercase">Live Preview</span>
                            <MathText :content="createForm.body" />
                        </div>
                    </div>

                    <div v-if="createForm.type === 'multiple_choice'" class="space-y-2">
                        <label class="block text-xs font-semibold">Pilihan Jawaban &amp; Kunci</label>
                        <div v-for="opt in createForm.options" :key="opt.label" class="flex items-center gap-2">
                            <input
                                type="radio"
                                :value="opt.label"
                                v-model="createForm.correct_option"
                                class="size-4 accent-emerald-600"
                                :title="`Set ${opt.label} sebagai kunci`"
                            />
                            <span class="w-6 text-sm font-bold">{{ opt.label }}.</span>
                            <input
                                v-model="opt.body"
                                type="text"
                                required
                                :placeholder="`Teks opsi ${opt.label} (bisa pakai $LaTeX$)`"
                                class="flex-1 rounded-lg border border-input bg-background px-3 py-1.5 text-sm"
                            />
                        </div>
                    </div>

                    <div v-else>
                        <label class="mb-1 block text-xs font-semibold">Pedoman Jawaban / Rubrik Penilaian</label>
                        <textarea
                            v-model="createForm.answer_key_text"
                            rows="2"
                            class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                        />
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-border pt-4">
                        <button type="button" @click="showCreateModal = false" class="rounded-lg border border-border px-4 py-2 text-xs font-semibold">
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="createForm.processing"
                            class="rounded-lg bg-gradient-to-r from-[#0284C7] to-[#0B2545] px-5 py-2 text-xs font-bold text-white"
                        >
                            Simpan Soal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
