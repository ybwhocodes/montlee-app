<script setup lang="ts">
import { computed } from 'vue';
import { cn } from '@/lib/utils';
import { provideTabsContext } from './useTabs';

const props = defineProps<{
    value: string;
    orientation?: 'horizontal' | 'vertical';
    class?: string;
}>();

const emit = defineEmits<{
    (e: 'update:value', value: string): void;
}>();

provideTabsContext(props.value);

function handleUpdateValue(value: string) {
    emit('update:value', value);
}

const orientation = computed(() => props.orientation ?? 'horizontal');

const wrapperClass = computed(() => cn('flex', orientation.value === 'vertical' ? 'flex-col' : '', props.class));

const listClass = computed(() => cn('inline-flex h-10 items-center justify-center rounded-md bg-muted p-1 text-muted-foreground', orientation.value === 'vertical' ? 'flex-col' : ''));

const contentClass = computed(() => cn('mt-2', orientation.value === 'vertical' ? 'mt-0 ml-2' : ''));
</script>

<template>
    <div :class="wrapperClass">
        <TabsList :data-orientation="orientation" :class="listClass">
            <slot />
        </TabsList>
        <div :class="contentClass">
            <slot name="content" />
        </div>
    </div>
</template>