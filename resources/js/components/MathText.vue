<script setup lang="ts">
import katex from 'katex';
import { computed } from 'vue';

const props = defineProps<{
    content: string;
    inline?: boolean;
}>();

function escapeHtml(raw: string): string {
    return raw
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function renderLatex(formula: string, displayMode: boolean): string {
    try {
        return katex.renderToString(formula.trim(), {
            displayMode,
            throwOnError: false,
            strict: false,
        });
    } catch {
        return escapeHtml(formula);
    }
}

const renderedHtml = computed(() => {
    const source = props.content ?? '';
    const pattern = /(\$\$[\s\S]+?\$\$|\$(?!\$)(?:\\.|[^$\\])+\$)/g;
    let lastIndex = 0;
    let output = '';
    let match: RegExpExecArray | null;

    while ((match = pattern.exec(source)) !== null) {
        if (match.index > lastIndex) {
            output += escapeHtml(source.slice(lastIndex, match.index));
        }

        const token = match[0];

        if (token.startsWith('$$') && token.endsWith('$$')) {
            const inner = token.slice(2, -2);
            output += `<span class="my-2 block overflow-x-auto py-1 text-center">${renderLatex(inner, true)}</span>`;
        } else {
            const inner = token.slice(1, -1);
            output += renderLatex(inner, false);
        }

        lastIndex = pattern.lastIndex;
    }

    if (lastIndex < source.length) {
        output += escapeHtml(source.slice(lastIndex));
    }

    return output;
});
</script>

<template>
    <span
        v-if="inline"
        class="math-text"
        v-html="renderedHtml"
    />
    <div
        v-else
        class="math-text leading-relaxed"
        v-html="renderedHtml"
    />
</template>
