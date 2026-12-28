<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, Layers } from '@lucide/vue';
import { dashboard } from '@/routes';

defineProps<{
    section: string;
    module: {
        title: string;
        category: string;
        description: string;
        highlights: string[];
        stats: Array<{ label: string; value: number }>;
    };
}>();
</script>

<template>
    <div class="flex flex-col gap-6 p-4 sm:p-6">
        <Head :title="module.title" />

        <div class="rounded-2xl border border-sidebar-border/80 bg-card p-6 sm:p-8">
            <div
                class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300"
            >
                <Layers class="size-3.5" />
                Modul {{ module.category }} &bull; Fondasi Siap Dikembangkan
            </div>

            <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">
                {{ module.title }}
            </h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-muted-foreground">
                {{ module.description }}
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div
                    v-for="stat in module.stats"
                    :key="stat.label"
                    class="rounded-xl border border-border bg-muted/30 p-4"
                >
                    <div class="text-xs text-muted-foreground">
                        {{ stat.label }}
                    </div>
                    <div class="mt-1 text-2xl font-bold">
                        {{ stat.value }}
                    </div>
                </div>
            </div>

            <div class="mt-6 rounded-xl border border-border bg-muted/20 p-5">
                <h2 class="text-sm font-bold">Rencana Fitur Utama</h2>
                <ul class="mt-3 space-y-2 text-sm text-muted-foreground">
                    <li
                        v-for="item in module.highlights"
                        :key="item"
                        class="flex items-start gap-2"
                    >
                        <CheckCircle2
                            class="mt-0.5 size-4 shrink-0 text-emerald-600 dark:text-emerald-400"
                        />
                        <span>{{ item }}</span>
                    </li>
                </ul>
            </div>

            <div class="mt-6">
                <Link
                    :href="dashboard()"
                    class="inline-flex items-center gap-2 rounded-lg border border-border bg-background px-4 py-2 text-sm font-medium transition hover:bg-muted"
                >
                    <ArrowLeft class="size-4" />
                    Kembali ke Dashboard
                </Link>
            </div>
        </div>
    </div>
</template>
