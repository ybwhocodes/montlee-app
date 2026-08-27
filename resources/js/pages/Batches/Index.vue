<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import type { Batch } from '@/Modules/Batch/types/batch';
import { BATCH_STATUS_OPTIONS } from '@/Modules/Batch/types/batch';
import type { Pond } from '@/Modules/Pond/types/pond';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogClose, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Boxes, Circle, Pencil, Plus, Search, Trash2 } from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manajemen Batch', href: '/batches' }],
    },
});

const props = defineProps<{
    batches: { data: Batch[]; total: number };
    ponds: Pond[];
    nextCode: string;
}>();

const search = ref('');
const statusFilter = ref('');
const dialogOpen = ref(false);
const editingBatch = ref<Batch | null>(null);

const form = useForm({
    code: '',
    name: '',
    seed_date: '',
    total_seed: 0,
    fish_type: '',
    seed_size: '',
    supplier: '',
    seed_price: '',
    status: 'PREPARATION',
    notes: '',
    pond_ids: [] as number[],
    seed_qty: [] as number[],
});

const statusConfig: Record<string, { variant: 'default' | 'secondary' | 'outline' | 'destructive'; label: string }> = {
    PREPARATION: { variant: 'secondary', label: 'Preparation' },
    ACTIVE: { variant: 'default', label: 'Aktif' },
    HARVEST_PARTIAL: { variant: 'outline', label: 'Panen Parsial' },
    HARVEST_COMPLETED: { variant: 'outline', label: 'Panen Selesai' },
    CANCELLED: { variant: 'destructive', label: 'Dibatalkan' },
};

const filteredBatches = computed(() => {
    let result = props.batches.data;
    if (search.value) {
        const q = search.value.toLowerCase();
        result = result.filter((b) => b.code.toLowerCase().includes(q) || b.name.toLowerCase().includes(q));
    }
    if (statusFilter.value) result = result.filter((b) => b.status === statusFilter.value);
    return result;
});

const activeBatches = computed(() => props.batches.data.filter((b) => b.status === 'ACTIVE').length);
const preparationBatches = computed(() => props.batches.data.filter((b) => b.status === 'PREPARATION').length);
const completedBatches = computed(() => props.batches.data.filter((b) => b.status === 'HARVEST_COMPLETED').length);

const statCards = computed(() => [
    { label: 'Total Batch', value: props.batches.total, iconClass: 'text-blue-600', valueClass: 'text-gray-900' },
    { label: 'Aktif', value: activeBatches.value, iconClass: 'text-green-600', valueClass: 'text-green-600' },
    { label: 'Preparation', value: preparationBatches.value, iconClass: 'text-gray-400', valueClass: 'text-gray-600' },
    { label: 'Selesai', value: completedBatches.value, iconClass: 'text-amber-500', valueClass: 'text-amber-600' },
]);

function openCreate() {
    editingBatch.value = null;
    form.reset();
    form.clearErrors();
    form.code = props.nextCode;
    form.status = 'PREPARATION';
    dialogOpen.value = true;
}

function openEdit(batch: Batch) {
    editingBatch.value = batch;
    form.code = batch.code;
    form.name = batch.name;
    form.seed_date = batch.seed_date?.slice(0, 10) ?? '';
    form.total_seed = batch.total_seed;
    form.fish_type = batch.fish_type ?? '';
    form.seed_size = batch.seed_size ?? '';
    form.supplier = batch.supplier ?? '';
    form.seed_price = batch.seed_price != null ? String(batch.seed_price) : '';
    form.status = batch.status;
    form.notes = batch.notes ?? '';
    form.pond_ids = [];
    form.seed_qty = [];
    form.clearErrors();
    dialogOpen.value = true;
}

function togglePond(pondId: number) {
    const index = form.pond_ids.indexOf(pondId);
    if (index >= 0) {
        form.pond_ids.splice(index, 1);
        form.seed_qty.splice(index, 1);
        return;
    }
    form.pond_ids.push(pondId);
    form.seed_qty.push(0);
}

function submitForm() {
    if (editingBatch.value) {
        form.patch(`/batches/${editingBatch.value.id}`, { preserveScroll: true, onSuccess: () => (dialogOpen.value = false) });
        return;
    }
    form.post('/batches', { preserveScroll: true, onSuccess: () => (dialogOpen.value = false) });
}

function deleteBatch(batch: Batch) {
    form.delete(`/batches/${batch.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Manajemen Batch" />

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6">
                <Heading title="Manajemen Batch" description="Kelola batch budidaya dan assignment kolam." />

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Card v-for="card in statCards" :key="card.label" class="shadow-sm">
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-500">{{ card.label }}</CardTitle>
                            <Circle class="h-5 w-5" :class="card.iconClass" />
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
                            <Input v-model="search" placeholder="Cari kode atau nama batch..." class="w-full pl-9 sm:w-72" />
                        </div>
                        <Select :model-value="statusFilter || '__all__'" @update:model-value="(v) => (statusFilter = v === '__all__' || v === null ? '' : String(v))">
                            <SelectTrigger class="w-full sm:w-48"><SelectValue placeholder="Semua Status" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="__all__">Semua Status</SelectItem>
                                <SelectItem v-for="s in BATCH_STATUS_OPTIONS" :key="s.value" :value="s.value">{{ s.label }}</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <Button @click="openCreate" class="w-full sm:w-auto"><Plus class="mr-2 h-4 w-4" />Tambah Batch</Button>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div v-if="filteredBatches.length === 0" class="flex flex-col items-center gap-3 px-6 py-20">
                        <Boxes class="h-14 w-14 text-gray-300" />
                        <h3 class="text-lg font-semibold text-gray-900">Belum ada batch</h3>
                        <p class="max-w-sm text-center text-sm text-gray-500">Tambah batch budidaya untuk mulai mengelola siklus produksi.</p>
                        <Button @click="openCreate" class="mt-2"><Plus class="mr-2 h-4 w-4" />Tambah Batch</Button>
                    </div>
                    <div v-else>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Kode</th>
                                        <th class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Nama</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Status</th>
                                        <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Bibit</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Kolam</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Tanggal</th>
                                        <th class="py-3.5 pl-3 pr-6 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    <tr v-for="batch in filteredBatches" :key="batch.id" class="transition-colors hover:bg-gray-50">
                                        <td class="whitespace-nowrap py-4 pl-6 pr-3 font-mono text-sm font-medium text-gray-900">{{ batch.code }}</td>
                                        <td class="px-3 py-4 text-sm font-medium text-gray-700"><span class="block max-w-56 truncate">{{ batch.name }}</span></td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 sm:table-cell"><Badge :variant="statusConfig[batch.status]?.variant ?? 'secondary'">{{ statusConfig[batch.status]?.label ?? batch.status }}</Badge></td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 sm:table-cell">{{ batch.total_seed.toLocaleString() }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 md:table-cell">{{ batch.batch_ponds?.length ?? 0 }} kolam</td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 md:table-cell">{{ new Date(batch.seed_date).toLocaleDateString() }}</td>
                                        <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                            <div class="inline-flex items-center gap-1">
                                                <Button variant="ghost" size="icon" class="h-8 w-8 text-gray-400 hover:bg-gray-100 hover:text-gray-700" aria-label="Edit batch" @click="openEdit(batch)"><Pencil class="h-4 w-4" /></Button>
                                                <Dialog>
                                                    <DialogTrigger as-child><Button variant="ghost" size="icon" class="h-8 w-8 text-gray-400 hover:bg-red-50 hover:text-red-600" aria-label="Hapus batch"><Trash2 class="h-4 w-4" /></Button></DialogTrigger>
                                                    <DialogContent><DialogHeader><DialogTitle>Hapus Batch</DialogTitle><DialogDescription>Yakin ingin menghapus batch "{{ batch.name }}"?</DialogDescription></DialogHeader><DialogFooter><DialogClose as-child><Button variant="outline">Batal</Button></DialogClose><Button variant="destructive" @click="deleteBatch(batch)">Hapus</Button></DialogFooter></DialogContent>
                                                </Dialog>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="border-t border-gray-100 bg-gray-50 px-6 py-3"><p class="text-sm text-gray-500">Menampilkan {{ filteredBatches.length }} dari {{ batches.total }} batch</p></div>
                    </div>
                </div>

                <Dialog v-model:open="dialogOpen">
                    <DialogContent class="max-h-[90vh] overflow-y-auto sm:max-w-[640px]">
                        <DialogHeader><DialogTitle>{{ editingBatch ? 'Edit Batch' : 'Tambah Batch' }}</DialogTitle><DialogDescription>{{ editingBatch ? 'Ubah detail batch.' : 'Tambahkan batch budidaya baru.' }}</DialogDescription></DialogHeader>
                        <form @submit.prevent="submitForm" class="space-y-5">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="grid gap-2"><Label for="code">Kode <span class="text-destructive">*</span></Label><Input id="code" v-model="form.code" placeholder="Otomatis" /><InputError :message="form.errors.code" /></div>
                                <div class="grid gap-2"><Label for="name">Nama <span class="text-destructive">*</span></Label><Input id="name" v-model="form.name" placeholder="Batch 1" /><InputError :message="form.errors.name" /></div>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="grid gap-2"><Label for="seed_date">Tanggal Tebar <span class="text-destructive">*</span></Label><Input id="seed_date" v-model="form.seed_date" type="date" /><InputError :message="form.errors.seed_date" /></div>
                                <div class="grid gap-2"><Label for="total_seed">Total Bibit <span class="text-destructive">*</span></Label><Input id="total_seed" v-model="form.total_seed" type="number" min="1" /><InputError :message="form.errors.total_seed" /></div>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="grid gap-2"><Label for="fish_type">Jenis Ikan</Label><Input id="fish_type" v-model="form.fish_type" placeholder="Lele" /></div>
                                <div class="grid gap-2"><Label for="seed_size">Ukuran Bibit</Label><Input id="seed_size" v-model="form.seed_size" placeholder="5-7 cm" /></div>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="grid gap-2"><Label for="supplier">Supplier</Label><Input id="supplier" v-model="form.supplier" placeholder="Nama supplier" /></div>
                                <div class="grid gap-2"><Label for="seed_price">Harga Bibit</Label><Input id="seed_price" v-model="form.seed_price" type="number" min="0" /></div>
                            </div>
                            <div class="grid gap-2"><Label for="status">Status <span class="text-destructive">*</span></Label><Select v-model="form.status"><SelectTrigger id="status"><SelectValue placeholder="Pilih status" /></SelectTrigger><SelectContent><SelectItem v-for="s in BATCH_STATUS_OPTIONS" :key="s.value" :value="s.value">{{ s.label }}</SelectItem></SelectContent></Select><InputError :message="form.errors.status" /></div>
                            <div v-if="!editingBatch" class="grid gap-3 rounded-xl border border-gray-200 p-4">
                                <Label>Assign Kolam</Label>
                                <p v-if="ponds.length === 0" class="text-sm text-gray-500">Tidak ada kolam kosong tersedia.</p>
                                <div v-for="pond in ponds" :key="pond.id" class="grid gap-2 rounded-lg border border-gray-100 p-3 sm:grid-cols-[1fr_140px] sm:items-center">
                                    <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" :checked="form.pond_ids.includes(pond.id)" @change="togglePond(pond.id)" />{{ pond.code }} - {{ pond.name }}</label>
                                    <Input v-if="form.pond_ids.includes(pond.id)" v-model="form.seed_qty[form.pond_ids.indexOf(pond.id)]" type="number" min="0" placeholder="Bibit" />
                                </div>
                            </div>
                            <div class="grid gap-2"><Label for="notes">Catatan</Label><Input id="notes" v-model="form.notes" type="textarea" placeholder="Catatan tambahan" /></div>
                            <DialogFooter><DialogClose as-child><Button type="button" variant="outline">Batal</Button></DialogClose><Button type="submit" :disabled="form.processing">{{ editingBatch ? 'Simpan' : 'Tambah' }}</Button></DialogFooter>
                        </form>
                    </DialogContent>
                </Dialog>
            </div>
        </div>
    </div>
</template>
