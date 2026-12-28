<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <img
        src="/images/logo-mark.png?v=2"
        alt="Logo Methodist Ujian & Olimpiade"
        :class="['object-contain', className]"
        v-bind="$attrs"
    />
</template>
