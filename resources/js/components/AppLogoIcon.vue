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
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" :class="className" v-bind="$attrs">
        <path d="M20,50 Q20,20 50,20 Q80,20 80,50 Q80,80 50,80 Q20,80 20,50" fill="none" stroke="#003366" stroke-width="4" />
        <path d="M35,45 Q40,35 50,35 Q60,35 65,45" fill="none" stroke="#008080" stroke-width="3" stroke-linecap="round" />
        <circle cx="50" cy="50" r="5" fill="#003366" />
        <text x="50" y="95" text-anchor="middle" font-family="sans-serif" font-weight="bold" font-size="12" fill="#003366">MONTLEE</text>
    </svg>
</template>
