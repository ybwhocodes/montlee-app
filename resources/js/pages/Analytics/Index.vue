<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { ArrowDown, ArrowUp, Scale, TrendingUp } from '@lucide/vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Analitik', href: '/analytics' }] } });

type Overview = {
    totalSeed: number;
    totalFeedKg: number;
    totalHarvestKg: number;
    totalRevenue: number;
    survivalRate: number | null;
    productivity: number;
    fcr: number;
    profit: number | null;
};

type BatchRow = {
    id: number;
    code: string;
    name: string;
    status: string;
    total_seed: number;
    total_feed_kg: number;
    total_harvest_kg: number;
    total_revenue: number;
    productivity: number;
    fcr: number;
};

type MonthlyRow = { month: string; amount: number };

const props = defineProps<{ overview: Overview; batches: BatchRow[]; monthlyHarvest: MonthlyRow[] }>();

const formatIDR = (v: number) => 'Rp ' + v.toLocaleString('id');
const formatNum = (v: number) => v.toLocaleString('id');

const kpiCards = computed(() => [
    { label: 'FCR', value: props.overview.fcr.toFixed(2), icon: Scale, color: 'text-amber-600', bg: 'bg-amber-50' },
    { label: 'Productivity', value: props.overview.productivity.toFixed(1) + ' kg/1000', icon: TrendingUp, color: 'text-blue-600', bg: 'bg-blue-50' },
    { label: 'Total Panen', value: formatNum(props.overview.totalHarvestKg) + ' kg', icon: ArrowUp, color: 'text-emerald-600', bg: 'bg-emerald-50' },
    { label: 'Revenue', value: formatIDR(props.overview.totalRevenue), icon: ArrowUp, color: 'text-emerald-600', bg: 'bg-emerald-50' },
]);

const maxMonthly = computed(() => Math.max(1, ...props.monthlyHarvest.map((m) => m.amount)));
</script>

<template>
    <Head title="Analitik" />
    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6">
                <Heading title="Analitik" description="KPI operasional: FCR, productivity, dan tren panen." />

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Card v-for="(kpi, idx) in kpiCards" :key="idx" class="shadow-sm">
                        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle class="text-sm font-medium text-gray-500">{{ kpi.label }}</CardTitle>
                            <component :is="kpi.icon" :class="['h-4 w-4 text-gray-500', kpi.color]" />
                        </CardHeader>
                        <CardContent>
                            <div :class="['text-2xl font-bold', kpi.color]">{{ kpi.value }}</div>
                        </CardContent>
                    </Card>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-3">
                        <h3 class="text-lg font-semibold text-gray-900">Tren Panen 6 Bulan Terakhir</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="flex items-end gap-2 h-48">
                            <div
                                v-for="m in props.monthlyHarvest"
                                :key="m.month"
                                class="flex-1 flex flex-col items-center gap-2"
                            >
                                <div
                                    class="w-full rounded-t bg-blue-500 transition-all hover:bg-blue-600"
                                    :style="{ height: (m.amount / maxMonthly) * 160 + 'px' }"
                                ></div>
                                <span class="text-xs text-gray-500">{{ m.month }}</span>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-between text-xs text-gray-500">
                            <span>Total: {{ formatIDR(monthlyHarvest.reduce((s, m) => s + m.amount, 0)) }}</span>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-3">
                        <h3 class="text-lg font-semibold text-gray-900">Kinerja Per Batch</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Kode</th>
                                    <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Nama</th>
                                    <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Bibit (kg)</th>
                                    <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Pakan (kg)</th>
                                    <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Panen (kg)</th>
                                    <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 lg:table-cell">Revenue</th>
                                    <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 xl:table-cell">FCR</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                <tr v-for="batch in props.batches" :key="batch.id" class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-mono font-medium text-gray-900">{{ batch.code }}</td>
                                    <td class="hidden px-3 py-4 text-sm text-gray-700 sm:table-cell">{{ batch.name }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 sm:table-cell">{{ formatNum(batch.total_seed) }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 md:table-cell">{{ formatNum(batch.total_feed_kg) }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 md:table-cell">{{ formatNum(batch.total_harvest_kg) }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 lg:table-cell">{{ formatIDR(batch.total_revenue) }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm font-medium text-gray-900 xl:table-cell">{{ batch.fcr.toFixed(2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
