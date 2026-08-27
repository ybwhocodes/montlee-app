<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Users as UsersIcon, Fish, Map, Wheat, Box, Scale } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { dashboard } from '@/routes';

defineOptions({ layout: { breadcrumbs: [{ title: 'Beranda', href: dashboard() }] } });

type Overview = {
    totalSeed: number;
    totalFeedKg: number;
    // totalMortality: number;
    totalHarvestKg: number;
    totalRevenue: number;
    totalCost: number;
    // survivalRate: number;
    productivity: number;
    fcr: number;
    profit: number;
};

const props = defineProps<{
    stats: {
        totalPonds: number;
        activeBatches: number;
        activeUsers: number;
    };
    overview: Overview;
    dailyActivity: { date: string; fullDate: string; feed: number; harvest: number; mortality: number }[];
    monthlyActivity: { month: string; fullMonth: string; feed: number; harvest: number; mortality: number }[];
}>();

const formatNum = (val: number) => Number(val).toLocaleString('id', { maximumFractionDigits: 1 });

const statCards = computed(() => [
    { label: 'Total Kolam', value: props.stats.totalPonds, iconClass: 'text-blue-500', valueClass: 'text-gray-900', icon: Map },
    { label: 'Batch Aktif', value: props.stats.activeBatches, iconClass: 'text-emerald-500', valueClass: 'text-emerald-600', icon: Box },
    { label: 'Total Bibit', value: formatNum(props.overview.totalSeed), iconClass: 'text-purple-500', valueClass: 'text-gray-900', icon: Fish },
    { label: 'User Aktif', value: props.stats.activeUsers, iconClass: 'text-amber-500', valueClass: 'text-amber-600', icon: UsersIcon },
]);

const kpiCards = computed(() => [
    // { label: 'Survival Rate (SR)', value: `${formatNum(props.overview.survivalRate)}%`, desc: 'Batas ideal > 80%', icon: Activity },
    { label: 'Total Panen', value: `${formatNum(props.overview.totalHarvestKg)} kg`, desc: 'Akumulasi total hasil panen', icon: Wheat },
    { label: 'Total Pakan', value: `${formatNum(props.overview.totalFeedKg)} kg`, desc: 'Akumulasi penggunaan pakan', icon: Scale },
    // { label: 'Total Kematian', value: `${formatNum(props.overview.totalMortality)} ekor`, desc: 'Akumulasi mortalitas', icon: HeartPulse },
]);

// Chart state
const activityPeriod = ref<'daily' | 'monthly'>('daily');

const activityData = computed(() => {
    const rows = activityPeriod.value === 'daily' ? props.dailyActivity : props.monthlyActivity;

    return rows.map((row) => ({
        ...row,
        label: 'date' in row ? row.date : row.month,
    }));
});

const maxActivityFeed = computed(() => {
    if (activityData.value.length === 0) {
        return 0;
    }

    return Math.max(...activityData.value.map(d => d.feed));
});

const maxActivityHarvest = computed(() => {
    if (activityData.value.length === 0) {
        return 0;
    }

    return Math.max(...activityData.value.map(d => d.harvest));
});

function getBarHeight(val: number, max: number) {
    if (max === 0 || val === 0) {
        return '0%';
    }

    return `${Math.max(2, (val / max) * 100)}%`;
}
</script>

<template>
    <Head title="Beranda" />
    <div class="px-4 py-6 sm:px-6 lg:px-8"><div class="mx-auto max-w-7xl"><div class="flex flex-col gap-6">
        <Heading title="Dashboard Operasional" description="Ringkasan operasional pembibitan, pakan, dan panen Montlee." />

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Card v-for="card in statCards" :key="card.label" class="shadow-sm border-gray-200">
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <CardTitle class="text-sm font-medium text-gray-500">{{ card.label }}</CardTitle>
                    <component :is="card.icon" class="h-5 w-5" :class="card.iconClass" />
                </CardHeader>
                <CardContent><div class="text-2xl font-bold" :class="card.valueClass">{{ card.value }}</div></CardContent>
            </Card>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Card v-for="kpi in kpiCards" :key="kpi.label" class="shadow-sm bg-blue-50/20 border-blue-100">
                <CardContent class="p-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-600"><component :is="kpi.icon" class="h-5 w-5" /></div>
                        <div><p class="text-sm font-medium text-gray-600">{{ kpi.label }}</p><p class="text-xl font-bold text-gray-900">{{ kpi.value }}</p></div>
                    </div>
                    <p class="mt-3 text-xs text-gray-500">{{ kpi.desc }}</p>
                </CardContent>
            </Card>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <Card class="shadow-sm border-gray-200">
                <CardHeader class="pb-2 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <CardTitle class="text-base font-semibold text-gray-800 flex items-center gap-2">
                            <Scale class="h-4 w-4 text-blue-500" />
                            Aktivitas Pakan
                        </CardTitle>
                        <div class="flex items-center gap-2">
                            <Select v-model="activityPeriod">
                                <SelectTrigger class="h-8 text-xs w-[120px]">
                                    <SelectValue placeholder="Pilih Periode" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="daily">14 Hari Terakhir</SelectItem>
                                    <SelectItem value="monthly">6 Bulan Terakhir</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="activityData.length === 0" class="flex h-48 flex-col items-center justify-center text-sm text-gray-400">
                        <Scale class="mb-2 h-8 w-8 opacity-20" /> Belum ada data pakan.
                    </div>
                    <div v-else class="flex h-56 items-end justify-between gap-1 px-2 sm:gap-2">
                        <div v-for="d in activityData" :key="d.label" class="group relative flex w-full flex-col items-center justify-end gap-1">
                            <div class="absolute -top-10 z-10 hidden flex-col items-center rounded bg-gray-900 px-2 py-1 text-xs text-white shadow-md group-hover:flex whitespace-nowrap">
                                <span class="font-semibold">{{ d.label }}</span>
                                <span class="text-blue-300">Pakan: {{ formatNum(d.feed) }} kg</span>
                            </div>
                            <div class="flex w-full items-end justify-center gap-1">
                                <div class="w-full max-w-[24px] rounded-t bg-blue-500 transition-all duration-300 hover:opacity-80" :style="{ height: getBarHeight(d.feed, maxActivityFeed) }"></div>
                            </div>
                            <span class="mt-2 text-[9px] font-medium text-gray-500 sm:text-[10px] -rotate-45 origin-top-left translate-y-2 whitespace-nowrap">{{ d.label }}</span>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <Card class="shadow-sm border-gray-200">
                <CardHeader class="pb-2 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <CardTitle class="text-base font-semibold text-gray-800 flex items-center gap-2">
                            <Wheat class="h-4 w-4 text-amber-500" />
                            Aktivitas Panen
                        </CardTitle>
                        <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
                            {{ activityPeriod === 'daily' ? '14 Hari Terakhir' : '6 Bulan Terakhir' }}
                        </div>
                    </div>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="activityData.length === 0" class="flex h-48 flex-col items-center justify-center text-sm text-gray-400">
                        <Wheat class="mb-2 h-8 w-8 opacity-20" /> Belum ada data panen.
                    </div>
                    <div v-else class="flex h-56 items-end justify-between gap-1 px-2 sm:gap-2">
                        <div v-for="d in activityData" :key="d.label" class="group relative flex w-full flex-col items-center justify-end gap-1">
                            <div class="absolute -top-10 z-10 hidden flex-col items-center rounded bg-gray-900 px-2 py-1 text-xs text-white shadow-md group-hover:flex whitespace-nowrap">
                                <span class="font-semibold">{{ d.label }}</span>
                                <span class="text-amber-300">Panen: {{ formatNum(d.harvest) }} kg</span>
                            </div>
                            <div class="flex w-full items-end justify-center gap-1">
                                <div class="w-full max-w-[24px] rounded-t bg-amber-400 transition-all duration-300 hover:opacity-80" :style="{ height: getBarHeight(d.harvest, maxActivityHarvest) }"></div>
                            </div>
                            <span class="mt-2 text-[9px] font-medium text-gray-500 sm:text-[10px] -rotate-45 origin-top-left translate-y-2 whitespace-nowrap">{{ d.label }}</span>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div></div></div>
</template>
