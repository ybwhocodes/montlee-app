<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { NavItem } from '@/types';

const sidebarNavItems: NavItem[] = [
    {
        title: 'Profil',
        href: editProfile(),
    },
    {
        title: 'Keamanan',
        href: editSecurity(),
    },
    // {
    //     title: 'Tampilan',
    //     href: editAppearance(),
    // },
];

const { isCurrentOrParentUrl } = useCurrentUrl();
</script>

<template>
    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6">
                <Heading
                    title="Pengaturan"
                    description="Kelola profil dan pengaturan akun Anda"
                />

                <div class="flex flex-col lg:flex-row lg:gap-12">
                    <aside class="w-full lg:w-48 lg:shrink-0">
                        <nav
                            class="flex flex-row gap-1 lg:flex-col"
                            aria-label="Pengaturan"
                        >
                            <Button
                                v-for="item in sidebarNavItems"
                                :key="toUrl(item.href)"
                                variant="ghost"
                                :class="[
                                    'justify-start',
                                    { 'bg-muted': isCurrentOrParentUrl(item.href) },
                                ]"
                                as-child
                            >
                                <Link :href="item.href">
                                    <component :is="item.icon" class="h-4 w-4" />
                                    {{ item.title }}
                                </Link>
                            </Button>
                        </nav>
                    </aside>

                    <Separator class="my-6 lg:hidden" />

                    <div class="flex-1 min-w-0">
                        <section class="max-w-xl space-y-12">
                            <slot />
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
