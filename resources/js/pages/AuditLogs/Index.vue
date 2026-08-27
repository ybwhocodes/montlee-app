<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Activity, Calendar, Circle, Filter, ListChecks, Search } from '@lucide/vue';
import { computed, ref } from 'vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import type { ActivityActionOption, ActivityLog, ActivityLogStats, ActivityModuleOption } from '@/Modules/AuditLog/types/activity-log';

defineOptions({ layout: { breadcrumbs: [{ title: 'Log Audit', href: '/audit-logs' }] } });

const props = defineProps<{
    logs: { data: ActivityLog[]; total: number };
    stats: ActivityLogStats;
    filters: { module: string | null; action: string | null; user_id: string | null; date_from: string | null; date_to: string | null; search: string | null };
    modules: ActivityModuleOption[];
    actions: ActivityActionOption[];
}>();

const search = ref<string>(props.filters.search ?? '');
const module = ref<string>(props.filters.module ?? '');
const action = ref<string>(props.filters.action ?? '');
const dateFrom = ref<string>(props.filters.date_from ?? '');
const dateTo = ref<string>(props.filters.date_to ?? '');

const ACTION_META: Record<string, { label: string; class: string }> = {
    CREATE: { label: 'Tambah', class: 'bg-green-100 text-green-700' },
    UPDATE: { label: 'Ubah', class: 'bg-blue-100 text-blue-700' },
    DELETE: { label: 'Hapus', class: 'bg-red-100 text-red-700' },
    APPROVE: { label: 'Setujui', class: 'bg-purple-100 text-purple-700' },
    LOGIN: { label: 'Login', class: 'bg-emerald-100 text-emerald-700' },
    LOGOUT: { label: 'Logout', class: 'bg-gray-100 text-gray-700' },
    EXPORT: { label: 'Export', class: 'bg-amber-100 text-amber-700' },
    VIEW: { label: 'Lihat', class: 'bg-slate-100 text-slate-700' },
};

const statCards = computed(() => [
    { label: 'Total Log', value: props.stats.total, iconClass: 'text-blue-600', valueClass: 'text-gray-900' },
    { label: 'Hari Ini', value: props.stats.today, iconClass: 'text-amber-500', valueClass: 'text-amber-600' },
    { label: 'Minggu Ini', value: props.stats.this_week, iconClass: 'text-green-600', valueClass: 'text-green-600' },
    { label: 'User Unik', value: props.stats.unique_users, iconClass: 'text-purple-500', valueClass: 'text-purple-600' },
]);

function applyFilters() {
    router.get('/audit-logs', {
        search: search.value || undefined,
        module: module.value || undefined,
        action: action.value || undefined,
        date_from: dateFrom.value || undefined,
        date_to: dateTo.value || undefined,
    }, { preserveState: true, preserveScroll: true });
}

function resetFilters() {
    search.value = '';
    module.value = '';
    action.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    router.get('/audit-logs', {}, { preserveState: true, preserveScroll: true });
}

function getModuleLabel(mod: string): string {
    return props.modules.find((m) => m.value === mod)?.label ?? mod;
}

function getActionLabel(act: string): string {
    return props.actions.find((a) => a.value === act)?.label ?? act;
}

function formatDate(iso: string): string {
    return new Date(iso).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
}
</script>

<template>
    <Head title="Log Audit" />
    <div class="px-4 py-6 sm:px-6 lg:px-8"><div class="mx-auto max-w-7xl"><div class="flex flex-col gap-6">
        <Heading title="Log Audit" description="Riwayat aktivitas seluruh user dalam sistem." />
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Card v-for="card in statCards" :key="card.label" class="shadow-sm">
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <CardTitle class="text-sm font-medium text-gray-500">{{ card.label }}</CardTitle>
                    <Circle class="h-5 w-5" :class="card.iconClass" />
                </CardHeader>
                <CardContent><div class="text-3xl font-bold" :class="card.valueClass">{{ card.value }}</div></CardContent>
            </Card>
        </div>

        <Card>
            <CardContent class="p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-gray-500">Cari</label>
                        <div class="relative">
                            <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                            <Input v-model="search" placeholder="Cari deskripsi..." class="pl-9" @keyup.enter="applyFilters" />
                        </div>
                    </div>
                    <div class="w-full sm:w-48">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-gray-500">Modul</label>
                        <Select :model-value="module || '__all__'" @update:model-value="(v) => { module = v === '__all__' || v === null ? '' : String(v); applyFilters(); }">
                            <SelectTrigger><SelectValue placeholder="Semua modul" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="__all__">Semua modul</SelectItem>
                                <SelectItem v-for="m in modules" :key="m.value" :value="m.value">{{ m.label }}</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="w-full sm:w-48">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</label>
                        <Select :model-value="action || '__all__'" @update:model-value="(v) => { action = v === '__all__' || v === null ? '' : String(v); applyFilters(); }">
                            <SelectTrigger><SelectValue placeholder="Semua aksi" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="__all__">Semua aksi</SelectItem>
                                <SelectItem v-for="a in actions" :key="a.value" :value="a.value">{{ a.label }}</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="w-full sm:w-44">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-gray-500">Dari</label>
                        <Input v-model="dateFrom" type="date" @change="applyFilters" />
                    </div>
                    <div class="w-full sm:w-44">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-gray-500">Sampai</label>
                        <Input v-model="dateTo" type="date" @change="applyFilters" />
                    </div>
                    <Button v-if="search || module || action || dateFrom || dateTo" variant="ghost" size="sm" @click="resetFilters">
                        <Filter class="mr-2 h-4 w-4" />Reset
                    </Button>
                </div>
            </CardContent>
        </Card>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div v-if="logs.data.length === 0" class="flex flex-col items-center gap-3 px-6 py-20">
                <ListChecks class="h-14 w-14 text-gray-300" />
                <h3 class="text-lg font-semibold text-gray-900">Belum ada log</h3>
                <p class="max-w-sm text-center text-sm text-gray-500">Aktivitas user akan tercatat otomatis di sini.</p>
            </div>
            <div v-else>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Waktu</th>
                                <th class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">User</th>
                                <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Modul</th>
                                <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Aksi</th>
                                <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Ref</th>
                                <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 lg:table-cell">IP Address</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="log in logs.data" :key="log.id" class="transition-colors hover:bg-gray-50">
                                <td class="whitespace-nowrap py-4 pl-6 pr-3 text-xs text-gray-700">
                                    <div class="flex items-center gap-2">
                                        <Calendar class="h-3.5 w-3.5 text-gray-400" />
                                        {{ formatDate(log.created_at) }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4">
                                    <div v-if="log.user" class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-700">{{ log.user.name.charAt(0).toUpperCase() }}</div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ log.user.name }}</p>
                                        </div>
                                    </div>
                                    <span v-else class="text-xs text-gray-400">System</span>
                                </td>
                                <td class="hidden px-3 py-4 sm:table-cell"><Badge variant="secondary">{{ getModuleLabel(log.module) }}</Badge></td>
                                <td class="hidden px-3 py-4 sm:table-cell">
                                    <span :class="['inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider', ACTION_META[log.action]?.class ?? 'bg-gray-100 text-gray-700']">
                                        {{ getActionLabel(log.action) }}
                                    </span>
                                </td>
                                <td class="hidden whitespace-nowrap px-3 py-4 text-xs text-gray-500 md:table-cell">#{{ log.reference_id ?? '-' }}</td>
                                <td class="hidden whitespace-nowrap px-3 py-4 font-mono text-xs text-gray-500 lg:table-cell">{{ log.ip_address ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex items-center justify-between border-t border-gray-100 bg-gray-50/50 px-6 py-3 text-xs text-gray-500">
                    <span>Menampilkan {{ logs.data.length }} dari {{ logs.total }} log</span>
                    <span class="flex items-center gap-1"><Activity class="h-3 w-3" /> Real-time</span>
                </div>
            </div>
        </div>
    </div></div></div>
</template>
