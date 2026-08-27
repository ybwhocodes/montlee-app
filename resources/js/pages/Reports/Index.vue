<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Heading from '@/components/Heading.vue';
import { FileSearch, Filter } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineOptions({ layout: { breadcrumbs: [{ title: 'Laporan', href: '/reports' }] } });

type FeedingRow = {
    id: number;
    feeding_date: string | null;
    session: string;
    batch: string | undefined;
    pond: string | undefined;
    user: string | undefined;
    feed_qty_kg: number;
    photo_url: string | null;
};

type HarvestRow = {
    id: number;
    code: string;
    harvest_date: string | null;
    batch: string | undefined;
    pond: string | undefined;
    harvest_qty_kg: number;
    price_per_kg: number;
    total_sales: number;
};

const props = defineProps<{
    tab: string;
    rows: FeedingRow[] | HarvestRow[];
    filters: Record<string, string | null | undefined>;
}>();

const tabs = [
    { value: 'feedings', label: 'Laporan Pakan' },
    { value: 'harvests', label: 'Laporan Panen' },
];

const localFilters = ref<Record<string, string>>({
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
});

watch(() => props.filters, (v) => {
    localFilters.value = { from: v.from ?? '', to: v.to ?? '' };
}, { deep: true });

function switchTab(value: string) {
    router.visit('/reports', { data: { tab: value }, preserveScroll: true });
}

function applyFilters() {
    router.visit('/reports', { data: { tab: props.tab, ...localFilters.value }, preserveScroll: true });
}

function resetFilters() {
    localFilters.value = { from: '', to: '' };
    router.visit('/reports', { data: { tab: props.tab }, preserveScroll: true });
}

const formatIDR = (v: number) => 'Rp ' + v.toLocaleString('id');
const formatNum = (v: number) => v.toLocaleString('id');
const showDateFilter = computed(() => ['feedings', 'harvests'].includes(props.tab));
const totalRows = computed(() => (props.rows as any[]).length);
</script>

<template>
    <Head title="Laporan" />
    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6">
                <Heading title="Laporan" description="Tinjau dan cetak laporan operasional pakan serta panen." />

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-3">
                        <div class="inline-flex flex-wrap items-center gap-1 rounded-lg bg-gray-100 p-0.5">
                            <button
                                v-for="t in tabs"
                                :key="t.value"
                                type="button"
                                @click="switchTab(t.value)"
                                :class="[
                                    'inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium transition-all',
                                    props.tab === t.value
                                        ? 'bg-white text-gray-900 shadow-sm'
                                        : 'text-gray-500 hover:text-gray-700',
                                ]"
                            >
                                {{ t.label }}
                            </button>
                        </div>
                    </div>

                    <div v-if="showDateFilter" class="flex flex-col gap-4 border-b border-gray-200 px-6 py-4 sm:flex-row sm:items-end">
                        <div class="grid gap-2">
                            <Label class="text-xs">Dari</Label>
                            <Input v-model="localFilters.from" type="date" class="w-44" />
                        </div>
                        <div class="grid gap-2">
                            <Label class="text-xs">Sampai</Label>
                            <Input v-model="localFilters.to" type="date" class="w-44" />
                        </div>
                        <div class="flex items-end gap-2">
                            <Button @click="applyFilters"><Filter class="mr-2 h-4 w-4" />Terapkan</Button>
                            <Button variant="outline" @click="resetFilters">Reset</Button>
                        </div>
                    </div>

                    <div v-if="totalRows === 0" class="flex flex-col items-center gap-3 px-6 py-20">
                        <FileSearch class="h-14 w-14 text-gray-300" />
                        <h3 class="text-lg font-semibold text-gray-900">Tidak ada data</h3>
                        <p class="max-w-sm text-center text-sm text-gray-500">Coba sesuaikan filter atau tambah data operasional.</p>
                    </div>
                    <div v-else>
                        <div v-if="props.tab === 'feedings'" class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal</th>
                                        <th class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Sesi</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Batch</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Kolam</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Petugas</th>
                                        <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Pakan (kg)</th>
                                        <th class="py-3.5 pl-3 pr-6 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Foto</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    <tr v-for="row in (props.rows as FeedingRow[])" :key="row.id" class="hover:bg-gray-50">
                                        <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm text-gray-900">{{ row.feeding_date ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-700">{{ row.session }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ row.batch ?? '-' }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ row.pond ?? '-' }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 md:table-cell">{{ row.user ?? '-' }}</td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 md:table-cell">{{ formatNum(row.feed_qty_kg) }}</td>
                                        <td class="whitespace-nowrap py-4 pl-3 pr-6">
                                            <a v-if="row.photo_url" :href="row.photo_url" target="_blank" class="text-xs text-blue-600 hover:underline">Lihat</a>
                                            <span v-else class="text-xs text-gray-400">-</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-else-if="props.tab === 'harvests'" class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Kode</th>
                                        <th class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Batch</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Kolam</th>
                                        <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Berat (kg)</th>
                                        <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Harga/kg</th>
                                        <th class="py-3.5 pl-3 pr-6 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    <tr v-for="row in (props.rows as HarvestRow[])" :key="row.id" class="hover:bg-gray-50">
                                        <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-mono font-medium text-gray-900">{{ row.code }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-700">{{ row.harvest_date ?? '-' }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ row.batch ?? '-' }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ row.pond ?? '-' }}</td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 md:table-cell">{{ formatNum(row.harvest_qty_kg) }}</td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 md:table-cell">{{ formatIDR(row.price_per_kg) }}</td>
                                        <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium tabular-nums text-gray-900">{{ formatIDR(row.total_sales) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="border-t border-gray-100 bg-gray-50 px-6 py-3">
                            <p class="text-sm text-gray-500">Menampilkan {{ totalRows }} baris</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
