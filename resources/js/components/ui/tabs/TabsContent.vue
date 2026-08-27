<script setup lang="ts">
import { computed } from 'vue';
import { cn } from '@/lib/utils';
import { useCurrentTab } from './useTabs';

const props = defineProps<{
    value: string;
    class?: string;
}>();

const { currentTab } = useCurrentTab();

const isActive = computed(() => currentTab.value === props.value);

const contentClass = computed(() =>
    cn(
        'mt-2 ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2',
        props.class,
    ),
);
</script>

<template>
    <div
        v-show="isActive"
        :class="contentClass"
        role="tabpanel"
        :id="`tabs-${value}-content`"
        :aria-labelledby="`tabs-${value}-trigger`"
    >
        <slot />
    </div>
</template>