<script setup lang="ts">
import { computed } from 'vue';
import { cn } from '@/lib/utils';

const props = defineProps<{
    class?: string;
    'data-orientation'?: 'horizontal' | 'vertical';
}>();

const orientation = computed(() => props['data-orientation'] ?? 'horizontal');

const listClass = computed(() =>
    cn(
        'inline-flex h-10 items-center justify-center rounded-md bg-muted p-1 text-muted-foreground',
        props.class,
        orientation.value === 'vertical' ? 'flex-col' : '',
    ),
);
</script>

<template>
    <div
        :class="listClass"
        :data-orientation="orientation"
        role="tablist"
        :aria-orientation="orientation"
    >
        <slot />
    </div>
</template>