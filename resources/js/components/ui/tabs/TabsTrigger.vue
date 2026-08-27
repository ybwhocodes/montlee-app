<script setup lang="ts">
import { computed } from 'vue';
import { cn } from '@/lib/utils';
import { useCurrentTab } from './useTabs';

const props = defineProps<{
    value: string;
    disabled?: boolean;
    class?: string;
}>();

const { currentTab, setCurrentTab } = useCurrentTab();

const isActive = computed(() => currentTab.value === props.value);

const triggerClass = computed(() =>
    cn(
        'inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm',
        isActive.value ? 'data-[state=active]' : 'data-[state=inactive]',
        props.class,
    ),
);
</script>

<template>
    <button
        type="button"
        :class="triggerClass"
        :disabled="disabled"
        role="tab"
        :aria-selected="isActive"
        :aria-controls="`tabs-${value}-content`"
        :id="`tabs-${value}-trigger`"
        :data-state="isActive ? 'active' : 'inactive'"
        data-orientation="horizontal"
        @click="setCurrentTab(value)"
    >
        <slot />
    </button>
</template>