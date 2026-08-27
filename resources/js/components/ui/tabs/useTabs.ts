import { inject, provide, ref, type Ref, computed } from 'vue';

const TABS_KEY = Symbol('tabs');

export interface TabsContext {
    currentTab: Ref<string>;
    setCurrentTab: (value: string) => void;
}

export function useTabsContext(): TabsContext {
    const context = inject<TabsContext>(TABS_KEY);
    if (!context) {
        throw new Error('useTabsContext must be used within a Tabs component');
    }
    return context;
}

export function provideTabsContext(initialValue: string): TabsContext {
    const currentTab = ref(initialValue);
    const setCurrentTab = (value: string) => {
        currentTab.value = value;
    };

    const context: TabsContext = {
        currentTab,
        setCurrentTab,
    };

    provide(TABS_KEY, context);
    return context;
}

export function useCurrentTab(): Pick<TabsContext, 'currentTab' | 'setCurrentTab'> {
    const context = useTabsContext();
    return {
        currentTab: context.currentTab,
        setCurrentTab: context.setCurrentTab,
    };
}