<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import MultiPhotoUpload from '@/components/MultiPhotoUpload.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogClose, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import type { Harvest, HarvestAssignment } from '@/Modules/Harvest/types/harvest';
import { CalendarDays, Pencil, Plus, Search, Trash2, Warehouse } from '@lucide/vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Panen', href: '/harvests' }] } });

const props = defineProps<{ 
    harvests: { data: Harvest[]; total: number }; 
    stats: { totalHarvests: number; totalQuantity: number; totalSales: number; avgPrice: number }; 
    assignments: HarvestAssignment[];
    filters?: { date_from: string | null; date_to: string | null };
}>();

const search        = ref('');
const dateFrom      = ref(props.filters?.date_from ?? '');
const dateTo        = ref(props.filters?.date_to ?? '');
const dialogOpen    = ref(false);
const editingHarvest = ref<Harvest | null>(null);
const assignmentValue = ref('');

const form = useForm({
    batch_id:      0,
    pond_id:       0,
    harvest_date:  new Date().toISOString().slice(0, 10),
    harvest_qty_kg: '',
    price_per_kg:   '',
    total_sales:    '',
    photos:         [] as (File | string)[],
    notes:          '',
});

const filteredHarvests = computed(() => {
    if (!search.value) return props.harvests.data;
    const q = search.value.toLowerCase();
    return props.harvests.data.filter((h) => 
        h.code.toLowerCase().includes(q) || 
        h.batch.code.toLowerCase().includes(q) || 
        h.pond.name.toLowerCase().includes(q)
    );
});

const statCards = computed(() => [
    { label: 'Total Panen', value: props.stats.totalHarvests, icon: Warehouse, valueClass: 'text-gray-900' },
    { label: 'Total Berat', value: props.stats.totalQuantity.toLocaleString('id') + ' kg', icon: Warehouse, valueClass: 'text-green-600' },
    { label: 'Total Penjualan', value: 'Rp ' + props.stats.totalSales.toLocaleString('id'), icon: CalendarDays, valueClass: 'text-amber-600' },
]);

function recalcTotal() {
    const qty = parseFloat(String(form.harvest_qty_kg)) || 0;
    const price = parseFloat(String(form.price_per_kg)) || 0;
    form.total_sales = (qty * price).toFixed(2);
}

watch([() => form.harvest_qty_kg, () => form.price_per_kg], recalcTotal);

watch(assignmentValue, (value) => {
    const [batchId, pondId] = value.split(':').map(Number);
    form.batch_id = batchId || 0;
    form.pond_id  = pondId  || 0;
});

function applyFilters() {
    router.get('/harvests', {
        date_from: dateFrom.value || undefined,
        date_to:   dateTo.value   || undefined,
    }, { preserveState: true, preserveScroll: true });
}

function resetDateFilters() {
    dateFrom.value = '';
    dateTo.value   = '';
    applyFilters();
}

function openCreate() {
    editingHarvest.value  = null;
    form.reset();
    form.clearErrors();
    form.harvest_date     = new Date().toISOString().slice(0, 10);
    form.photos           = [];
    form.notes            = '';
    assignmentValue.value = '';
    dialogOpen.value      = true;
}

function openEdit(harvest: Harvest) {
    editingHarvest.value  = harvest;
    form.batch_id         = harvest.batch_id;
    form.pond_id          = harvest.pond_id;
    form.harvest_date     = harvest.harvest_date?.slice(0, 10) ?? '';
    form.harvest_qty_kg   = harvest.harvest_qty_kg;
    form.price_per_kg     = harvest.price_per_kg;
    form.total_sales      = harvest.total_sales;
    form.photos           = harvest.photos ?? [];
    form.notes            = harvest.notes ?? '';
    assignmentValue.value = `${harvest.batch_id}:${harvest.pond_id}`;
    form.clearErrors();
    dialogOpen.value      = true;
}

function submitForm() {
    if (editingHarvest.value) {
        form.patch(`/harvests/${editingHarvest.value.id}`, {
            preserveScroll: true,
            forceFormData:  true,
            onSuccess:      () => (dialogOpen.value = false),
        });
        return;
    }
    form.post('/harvests', {
        preserveScroll: true,
        forceFormData:  true,
        onSuccess:      () => (dialogOpen.value = false),
    });
}

function deleteHarvest(harvest: Harvest) {
    form.delete(`/harvests/${harvest.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Panen" />

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6">
                <Heading title="Pencatatan Panen" description="Catat hasil panen ikan dengan berat dan harga penjualan." />

                <div class="grid gap-4 sm:grid-cols-3">
                    <Card v-for="card in statCards" :key="card.label" class="shadow-sm">
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-500">{{ card.label }}</CardTitle>
                            <component :is="card.icon" class="h-5 w-5 text-gray-400" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-3xl font-bold" :class="card.valueClass">{{ card.value }}</div>
                        </CardContent>
                    </Card>
                </div>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="relative">
                            <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                            <Input v-model="search" placeholder="Cari kode, batch, kolam..." class="w-full pl-9 sm:w-64" />
                        </div>
                        <Input v-model="dateFrom" type="date" class="w-full text-xs sm:w-36" @change="applyFilters" />
                        <span class="hidden text-gray-400 sm:inline">–</span>
                        <Input v-model="dateTo" type="date" class="w-full text-xs sm:w-36" @change="applyFilters" />
                        <Button v-if="dateFrom || dateTo" variant="ghost" size="sm" @click="resetDateFilters">Reset</Button>
                    </div>
                    <Button @click="openCreate" class="w-full sm:w-auto">
                        <Plus class="mr-2 h-4 w-4" />Tambah Panen
                    </Button>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div v-if="filteredHarvests.length === 0" class="flex flex-col items-center gap-3 px-6 py-20">
                        <Warehouse class="h-14 w-14 text-gray-300" />
                        <h3 class="text-lg font-semibold text-gray-900">Belum ada panen</h3>
                        <p class="max-w-sm text-center text-sm text-gray-500">
                            Catat hasil panen setelah batch siap dipanen.
                        </p>
                        <Button @click="openCreate" class="mt-2">
                            <Plus class="mr-2 h-4 w-4" />Tambah Panen
                        </Button>
                    </div>
                    <div v-else>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 whitespace-nowrap w-24">Kode</th>
                                        <th class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Batch</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Kolam</th>
                                        <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Berat (kg)</th>
                                        <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Harga/kg</th>
                                        <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Total</th>
                                        <th class="py-3.5 pl-3 pr-6 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    <tr v-for="harvest in filteredHarvests" :key="harvest.id" class="transition-colors hover:bg-gray-50">
                                        <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-mono font-medium text-gray-900">{{ harvest.code }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-700">{{ new Date(harvest.harvest_date).toLocaleDateString('id') }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ harvest.batch.code }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ harvest.pond.name }}</td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums font-medium text-gray-700 md:table-cell">
                                            {{ Number(harvest.harvest_qty_kg).toLocaleString('id') }}
                                        </td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 md:table-cell">
                                            Rp {{ Number(harvest.price_per_kg).toLocaleString('id') }}
                                        </td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-900 font-medium md:table-cell">
                                            Rp {{ Number(harvest.total_sales).toLocaleString('id') }}
                                        </td>
                                        <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                            <div class="inline-flex items-center gap-1">
                                                <Button variant="ghost" size="icon" class="h-8 w-8 text-gray-400 hover:bg-gray-100 hover:text-gray-700" @click="openEdit(harvest)">
                                                    <Pencil class="h-4 w-4" />
                                                </Button>
                                                <Dialog>
                                                    <DialogTrigger as-child>
                                                        <Button variant="ghost" size="icon" class="h-8 w-8 text-gray-400 hover:bg-red-50 hover:text-red-600">
                                                            <Trash2 class="h-4 w-4" />
                                                        </Button>
                                                    </DialogTrigger>
                                                    <DialogContent>
                                                        <DialogHeader>
                                                            <DialogTitle>Hapus Data Panen</DialogTitle>
                                                            <DialogDescription>Yakin ingin menghapus catatan panen ini?</DialogDescription>
                                                        </DialogHeader>
                                                        <DialogFooter>
                                                            <DialogClose as-child><Button variant="outline">Batal</Button></DialogClose>
                                                            <Button variant="destructive" @click="deleteHarvest(harvest)">Hapus</Button>
                                                        </DialogFooter>
                                                    </DialogContent>
                                                </Dialog>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="border-t border-gray-100 bg-gray-50 px-6 py-3">
                            <p class="text-sm text-gray-500">Menampilkan {{ filteredHarvests.length }} dari {{ harvests.total }} panen</p>
                        </div>
                    </div>
                </div>

                <Dialog v-model:open="dialogOpen">
                    <DialogContent class="max-h-[90vh] overflow-y-auto sm:max-w-[560px]">
                        <DialogHeader>
                            <DialogTitle>{{ editingHarvest ? 'Edit Panen' : 'Catat Panen Baru' }}</DialogTitle>
                            <DialogDescription>
                                {{ editingHarvest ? 'Ubah data panen.' : 'Catat hasil panen batch aktif.' }}
                            </DialogDescription>
                        </DialogHeader>

                        <form @submit.prevent="submitForm" class="space-y-4">
                            <div class="grid gap-2">
                                <Label>Batch & Kolam <span class="text-destructive">*</span></Label>
                                <Select v-model="assignmentValue">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Pilih batch dan kolam" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="a in assignments" :key="a.id" :value="`${a.batch_id}:${a.pond_id}`">
                                            {{ a.batch.code }} – {{ a.pond.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.batch_id || form.errors.pond_id" />
                            </div>

                            <div class="grid gap-2">
                                <Label>Tanggal Panen <span class="text-destructive">*</span></Label>
                                <Input v-model="form.harvest_date" type="date" />
                                <InputError :message="form.errors.harvest_date" />
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="grid gap-2">
                                    <Label>Berat (kg) <span class="text-destructive">*</span></Label>
                                    <Input v-model="form.harvest_qty_kg" type="number" step="0.01" min="0.01" placeholder="0.00" />
                                    <InputError :message="form.errors.harvest_qty_kg" />
                                </div>
                                <div class="grid gap-2">
                                    <Label>Harga per kg (Rp) <span class="text-destructive">*</span></Label>
                                    <Input v-model="form.price_per_kg" type="number" step="100" min="0" placeholder="0" />
                                    <InputError :message="form.errors.price_per_kg" />
                                </div>
                            </div>

                            <div class="grid gap-2">
                                <Label>Total Penjualan (Rp)</Label>
                                <Input v-model="form.total_sales" type="number" step="0.01" min="0" placeholder="Otomatis dihitung" readonly />
                                <InputError :message="form.errors.total_sales" />
                            </div>

                            <div class="grid gap-2">
                                <Label>Foto Dokumentasi</Label>
                                <MultiPhotoUpload v-model="form.photos" :existing-url="editingHarvest?.photo_url" />
                                <InputError :message="form.errors.photos" />
                            </div>

                            <div class="grid gap-2">
                                <Label>Catatan</Label>
                                <Input v-model="form.notes" placeholder="Catatan tambahan (opsional)" />
                                <InputError :message="form.errors.notes" />
                            </div>

                            <DialogFooter>
                                <DialogClose as-child><Button type="button" variant="outline">Batal</Button></DialogClose>
                                <Button type="submit" :disabled="form.processing">{{ editingHarvest ? 'Simpan' : 'Catat' }}</Button>
                            </DialogFooter>
                        </form>
                    </DialogContent>
                </Dialog>
            </div>
        </div>
    </div>
</template>
