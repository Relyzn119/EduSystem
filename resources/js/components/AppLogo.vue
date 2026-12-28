<script setup lang="ts">
import { Trophy } from '@lucide/vue';
</script>

<template>
    <div
        class="flex aspect-square size-8 items-center justify-center rounded-md bg-gradient-to-br from-blue-700 to-indigo-900 text-amber-300 shadow-sm"
    >
        <Trophy class="size-4" />
    </div>
    <div class="ml-1 grid flex-1 text-left text-sm">
        <span class="mb-0.5 truncate leading-tight font-semibold">
            Cendekia CBT
        </span>
        <span class="truncate text-[10px] leading-tight text-muted-foreground">
            Ujian &amp; Olimpiade
        </span>
    </div>
</template>
