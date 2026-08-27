import type { ComputedRef, Ref } from 'vue';
import { computed, onMounted, ref } from 'vue';

export type UseAppearanceReturn = {
    appearance: Ref<'light'>;
    resolvedAppearance: ComputedRef<'light'>;
    updateAppearance: () => void;
};

export function initializeTheme(): void {
}

const appearance = ref<'light'>('light');

export function useAppearance(): UseAppearanceReturn {
    const resolvedAppearance = computed<'light'>(() => 'light');

    function updateAppearance() {
    }

    return {
        appearance,
        resolvedAppearance,
        updateAppearance,
    };
}
