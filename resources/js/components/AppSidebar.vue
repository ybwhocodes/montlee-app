<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutGrid,
    Users as UsersIcon,
    Fish as FishIcon,
    Boxes as BoxesIcon,
    Utensils as UtensilsIcon,
    Wheat as WheatIcon,
    ChartLine as ChartLineIcon,
    FileText,
    ClipboardList as ClipboardListIcon,
    Settings as SettingsIcon,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';
import { computed } from 'vue';

const page = usePage();
const userRole = computed(() => page.props.auth.user?.role?.name);

const mainNavItems = computed<NavItem[]>(() => {
    const isManager = ['Owner', 'Supervisor'].includes(userRole.value as string);

    return [
        {
            title: 'Beranda',
            href: dashboard(),
            icon: LayoutGrid,
        },
        {
            title: 'Master Data',
            href: '#',
            icon: SettingsIcon,
            show: isManager,
            children: [
                { title: 'Kolam', href: '/ponds', icon: FishIcon },
                { title: 'Batch', href: '/batches', icon: BoxesIcon },
            ],
        },
        {
            title: 'Operasional',
            href: '#',
            icon: ClipboardListIcon,
            children: [
                { title: 'Pakan', href: '/feedings', icon: UtensilsIcon },
                { title: 'Panen', href: '/harvests', icon: WheatIcon },
            ],
        },
        {
            title: 'Laporan & Analitik',
            href: '#',
            icon: ChartLineIcon,
            show: isManager,
            children: [
                { title: 'Laporan', href: '/reports?report=feeding', icon: FileText },
                { title: 'Efisiensi FCR', href: '/analytics?fcr=true', icon: ChartLineIcon },
            ],
        },
    ].filter(item => item.show !== false) as NavItem[];
});

const footerNavItems = computed<NavItem[]>(() => [
    {
        title: 'Pengguna',
        href: '/users',
        icon: UsersIcon,
    },
]);
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
