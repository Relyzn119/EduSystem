<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Award, Eye, Save } from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Pengaturan Sertifikat', href: '/admin/certificates/settings' },
        ],
    },
});

const props = defineProps<{
    setting: {
        institution_name: string;
        head_title: string;
        head_name: string;
        committee_title: string;
        committee_name: string;
        signature_type: 'digital' | 'basah';
        use_bg_watermark: boolean;
        head_signature_path: string | null;
        committee_signature_path: string | null;
    };
}>();

const form = useForm({
    institution_name: props.setting.institution_name,
    head_title: props.setting.head_title,
    head_name: props.setting.head_name,
    committee_title: props.setting.committee_title,
    committee_name: props.setting.committee_name,
    signature_type: props.setting.signature_type,
    use_bg_watermark: props.setting.use_bg_watermark,
    head_signature: null as File | null,
    committee_signature: null as File | null,
});

function saveSettings(): void {
    form.post('/admin/certificates/settings', {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <div class="mx-auto flex w-full max-w-4xl flex-col gap-6 p-4 sm:p-6">
        <Head title="Pengaturan Sertifikat" />

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <div class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-[#0284C7] dark:bg-sky-950 dark:text-sky-300">
                    <Award class="size-3.5" />
                    E-Sertifikat • Format A4 Landscape
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight">
                    Pengaturan Cetak Sertifikat
                </h1>
                <p class="text-sm text-muted-foreground">
                    Atur nama penandatangan, mode tanda tangan (digital / basah), watermark latar belakang, dan upload gambar tanda tangan.
                </p>
            </div>

            <a
                href="/admin/certificates/preview"
                target="_blank"
                class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-sky-50 px-4 py-2.5 text-xs font-bold text-[#0B2545] transition hover:bg-sky-100"
            >
                <Eye class="size-4" />
                Preview Contoh Sertifikat
            </a>
        </div>

        <form @submit.prevent="saveSettings" class="space-y-6 rounded-2xl border border-border bg-card p-6 shadow-xs sm:p-8">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-bold">Nama Institusi / Sekolah Penyelenggara</label>
                    <input
                        v-model="form.institution_name"
                        type="text"
                        required
                        class="w-full rounded-xl border border-input bg-background px-3.5 py-2.5 text-sm"
                    />
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold">Jabatan Penandatangan 1</label>
                    <input
                        v-model="form.head_title"
                        type="text"
                        required
                        class="w-full rounded-xl border border-input bg-background px-3.5 py-2.5 text-sm"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">Nama Penandatangan 1</label>
                    <input
                        v-model="form.head_name"
                        type="text"
                        required
                        class="w-full rounded-xl border border-input bg-background px-3.5 py-2.5 text-sm"
                    />
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold">Jabatan Penandatangan 2</label>
                    <input
                        v-model="form.committee_title"
                        type="text"
                        required
                        class="w-full rounded-xl border border-input bg-background px-3.5 py-2.5 text-sm"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">Nama Penandatangan 2</label>
                    <input
                        v-model="form.committee_name"
                        type="text"
                        required
                        class="w-full rounded-xl border border-input bg-background px-3.5 py-2.5 text-sm"
                    />
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold">Tipe Tanda Tangan</label>
                    <select
                        v-model="form.signature_type"
                        class="w-full rounded-xl border border-input bg-background px-3.5 py-2.5 text-sm"
                    >
                        <option value="digital">Digital (Tampilkan Gambar / SVG)</option>
                        <option value="basah">Basah (Area Kosong untuk TTD Fisik)</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <label class="flex items-center gap-2.5 rounded-xl border border-border bg-muted/30 px-4 py-2.5 text-sm font-medium">
                        <input
                            v-model="form.use_bg_watermark"
                            type="checkbox"
                            class="size-4 accent-[#0284C7]"
                        />
                        Tampilkan Watermark &amp; Bingkai
                    </label>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold">Upload TTD Penandatangan 1 (Opsional)</label>
                    <input
                        type="file"
                        accept=".png,.jpg,.jpeg,.svg"
                        @change="(e) => (form.head_signature = (e.target as HTMLInputElement).files?.[0] ?? null)"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-xs"
                    />
                    <p v-if="setting.head_signature_path" class="mt-1 text-[11px] text-emerald-600">
                        Tersimpan: {{ setting.head_signature_path }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold">Upload TTD Penandatangan 2 (Opsional)</label>
                    <input
                        type="file"
                        accept=".png,.jpg,.jpeg,.svg"
                        @change="(e) => (form.committee_signature = (e.target as HTMLInputElement).files?.[0] ?? null)"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-xs"
                    />
                    <p v-if="setting.committee_signature_path" class="mt-1 text-[11px] text-emerald-600">
                        Tersimpan: {{ setting.committee_signature_path }}
                    </p>
                </div>
            </div>

            <div class="flex justify-end border-t border-border pt-4">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#0284C7] to-[#0B2545] px-6 py-3 text-xs font-bold text-white uppercase shadow-md transition hover:brightness-110 disabled:opacity-50"
                >
                    <Save class="size-4" />
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan' }}
                </button>
            </div>
        </form>
    </div>
</template>
