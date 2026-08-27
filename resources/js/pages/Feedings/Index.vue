<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import PhotoUpload from '@/components/PhotoUpload.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogClose, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import type { Feeding, FeedingAssignment } from '@/Modules/Feeding/types/feeding';
import { FEEDING_SESSION_OPTIONS } from '@/Modules/Feeding/types/feeding';
import { CalendarDays, Pencil, Plus, Scale, Search, Trash2, Utensils } from '@lucide/vue';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Pakan', href: '/feedings' }] },
});

const props = defineProps<{
    feedings: { data: Feeding[]; total: number };
    assignments: FeedingAssignment[];
    filters?: { date_from: string | null; date_to: string | null };
}>();

const search       = ref('');
const sessionFilter = ref('');
const dateFrom     = ref(props.filters?.date_from ?? '');
const dateTo       = ref(props.filters?.date_to ?? '');
const dialogOpen   = ref(false);
const editingFeeding = ref<Feeding | null>(null);
const assignmentValue = ref('');

const form = useForm({
    batch_id:     0,
    pond_id:      0,
    feeding_date: new Date().toISOString().slice(0, 10),
    feeding_time: new Date().toTimeString().slice(0, 5),
    session:      'MORNING',
    feed_qty_kg:  '',
    photo:        null as File | null,
    latitude:     '',
    longitude:    '',
    notes:        '',
});

const sessionConfig: Record<string, string> = {
    MORNING:   'Pagi',
    AFTERNOON: 'Siang',
    EVENING:   'Sore',
    NIGHT:     'Malam',
};

const filteredFeedings = computed(() => {
    let result = props.feedings.data;
    if (search.value) {
        const q = search.value.toLowerCase();
        result = result.filter(
            (f) => f.batch.code.toLowerCase().includes(q) || f.pond.name.toLowerCase().includes(q),
        );
    }
    if (sessionFilter.value) result = result.filter((f) => f.session === sessionFilter.value);
    return result;
});

const totalFeedQty = computed(() =>
    props.feedings.data.reduce((total, f) => total + Number(f.feed_qty_kg), 0),
);

const todayFeedings = computed(() =>
    props.feedings.data.filter(
        (f) => f.feeding_date?.slice(0, 10) === new Date().toISOString().slice(0, 10),
    ).length,
);

const statCards = computed(() => [
    { label: 'Total Feeding', value: props.feedings.total, icon: Utensils, valueClass: 'text-gray-900' },
    { label: 'Hari Ini', value: todayFeedings.value, icon: CalendarDays, valueClass: 'text-green-600' },
    { label: 'Total Pakan', value: `${totalFeedQty.value.toLocaleString('id')} kg`, icon: Scale, valueClass: 'text-amber-600' },
]);

watch(assignmentValue, (value) => {
    const [batchId, pondId] = value.split(':').map(Number);
    form.batch_id = batchId || 0;
    form.pond_id  = pondId  || 0;
});

function applyFilters() {
    router.get(
        '/feedings',
        { date_from: dateFrom.value || undefined, date_to: dateTo.value || undefined },
        { preserveState: true, preserveScroll: true },
    );
}

function resetDateFilters() {
    dateFrom.value = '';
    dateTo.value   = '';
    applyFilters();
}

function openCreate() {
    editingFeeding.value = null;
    form.reset();
    form.clearErrors();
    form.feeding_date = new Date().toISOString().slice(0, 10);
    form.feeding_time = new Date().toTimeString().slice(0, 5);
    form.session      = 'MORNING';
    assignmentValue.value = '';
    dialogOpen.value = true;
}

function openEdit(feeding: Feeding) {
    editingFeeding.value  = feeding;
    form.batch_id         = feeding.batch_id;
    form.pond_id          = feeding.pond_id;
    form.feeding_date     = feeding.feeding_date?.slice(0, 10) ?? '';
    form.feeding_time     = feeding.feeding_time?.slice(0, 5) ?? '';
    form.session          = feeding.session;
    form.feed_qty_kg      = String(feeding.feed_qty_kg);
    form.photo            = null;
    form.latitude         = feeding.latitude  != null ? String(feeding.latitude)  : '';
    form.longitude        = feeding.longitude != null ? String(feeding.longitude) : '';
    form.notes            = feeding.notes ?? '';
    assignmentValue.value = `${feeding.batch_id}:${feeding.pond_id}`;
    form.clearErrors();
    dialogOpen.value = true;
}

function getCurrentLocation(): Promise<void> {
    return new Promise((resolve) => {
        if (!navigator.geolocation) { resolve(); return; }
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                form.latitude  = String(pos.coords.latitude);
                form.longitude = String(pos.coords.longitude);
                resolve();
            },
            () => resolve(),
            { enableHighAccuracy: true, timeout: 10000 },
        );
    });
}

async function submitForm() {
    await getCurrentLocation();

    if (editingFeeding.value) {
        form.patch(`/feedings/${editingFeeding.value.id}`, {
            preserveScroll: true,
            forceFormData:  true,
            onSuccess:      () => (dialogOpen.value = false),
        });
        return;
    }
    form.post('/feedings', {
        preserveScroll: true,
        forceFormData:  true,
        onSuccess:      () => (dialogOpen.value = false),
    });
}

function deleteFeeding(feeding: Feeding) {
    form.delete(`/feedings/${feeding.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Pakan" />

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6">
                <Heading title="Pencatatan Pakan" description="Catat pemberian pakan pelet harian per batch dan kolam." />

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
                            <Input v-model="search" placeholder="Cari batch atau kolam..." class="w-full pl-9 sm:w-64" />
                        </div>
                        <Select
                            :model-value="sessionFilter || '__all__'"
                            @update:model-value="(v) => (sessionFilter = v === '__all__' || v === null ? '' : String(v))"
                        >
                            <SelectTrigger class="w-full sm:w-36"><SelectValue placeholder="Semua Sesi" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="__all__">Semua Sesi</SelectItem>
                                <SelectItem v-for="s in FEEDING_SESSION_OPTIONS" :key="s.value" :value="s.value">{{ s.label }}</SelectItem>
                            </SelectContent>
                        </Select>
                        <Input v-model="dateFrom" type="date" class="w-full sm:w-36 text-xs" @change="applyFilters" />
                        <span class="hidden sm:inline text-gray-400">–</span>
                        <Input v-model="dateTo" type="date" class="w-full sm:w-36 text-xs" @change="applyFilters" />
                        <Button v-if="dateFrom || dateTo" variant="ghost" size="sm" @click="resetDateFilters">Reset</Button>
                    </div>
                    <Button @click="openCreate" class="w-full sm:w-auto">
                        <Plus class="mr-2 h-4 w-4" />Tambah Pakan
                    </Button>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div v-if="filteredFeedings.length === 0" class="flex flex-col items-center gap-3 px-6 py-20">
                        <Utensils class="h-14 w-14 text-gray-300" />
                        <h3 class="text-lg font-semibold text-gray-900">Belum ada data pakan</h3>
                        <p class="max-w-sm text-center text-sm text-gray-500">
                            Catat pemberian pakan pertama untuk batch aktif.
                        </p>
                        <Button @click="openCreate" class="mt-2">
                            <Plus class="mr-2 h-4 w-4" />Tambah Pakan
                        </Button>
                    </div>
                    <div v-else>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal</th>
                                        <th class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Batch</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Kolam</th>
                                        <th class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell">Sesi</th>
                                        <th class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Pakan (kg)</th>
                                        <th class="py-3.5 pl-3 pr-6 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    <tr v-for="feeding in filteredFeedings" :key="feeding.id" class="transition-colors hover:bg-gray-50">
                                        <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm text-gray-900">
                                            {{ new Date(feeding.feeding_date).toLocaleDateString('id') }}
                                            <span class="ml-1 text-xs text-gray-400">{{ feeding.feeding_time?.slice(0, 5) }}</span>
                                        </td>
                                        <td class="px-3 py-4 text-sm font-medium text-gray-700">{{ feeding.batch.code }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ feeding.pond.name }}</td>
                                        <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ sessionConfig[feeding.session] ?? feeding.session }}</td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums font-medium text-gray-700 md:table-cell">
                                            {{ Number(feeding.feed_qty_kg).toLocaleString('id') }} kg
                                        </td>
                                        <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                            <div class="inline-flex items-center gap-1">
                                                <Button variant="ghost" size="icon" class="h-8 w-8 text-gray-400 hover:bg-gray-100 hover:text-gray-700" @click="openEdit(feeding)">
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
                                                            <DialogTitle>Hapus Data Pakan</DialogTitle>
                                                            <DialogDescription>Yakin ingin menghapus catatan pakan ini?</DialogDescription>
                                                        </DialogHeader>
                                                        <DialogFooter>
                                                            <DialogClose as-child><Button variant="outline">Batal</Button></DialogClose>
                                                            <Button variant="destructive" @click="deleteFeeding(feeding)">Hapus</Button>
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
                            <p class="text-sm text-gray-500">
                                Menampilkan {{ filteredFeedings.length }} dari {{ feedings.total }} catatan
                            </p>
                        </div>
                    </div>
                </div>

                <Dialog v-model:open="dialogOpen">
                    <DialogContent class="max-h-[90vh] overflow-y-auto sm:max-w-[560px]">
                        <DialogHeader>
                            <DialogTitle>{{ editingFeeding ? 'Edit Catatan Pakan' : 'Tambah Catatan Pakan' }}</DialogTitle>
                            <DialogDescription>
                                {{ editingFeeding ? 'Ubah data pemberian pakan.' : 'Catat pemberian pelet untuk batch aktif.' }}
                            </DialogDescription>
                        </DialogHeader>

                        <form @submit.prevent="submitForm" class="space-y-4">
                            <div class="grid gap-2">
                                <Label>Batch & Kolam <span class="text-destructive">*</span></Label>
                                <Select v-model="assignmentValue">
                                    <SelectTrigger><SelectValue placeholder="Pilih batch dan kolam" /></SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="a in assignments" :key="a.id" :value="`${a.batch_id}:${a.pond_id}`">
                                            {{ a.batch.code }} – {{ a.pond.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.batch_id || form.errors.pond_id" />
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="grid gap-2">
                                    <Label>Tanggal <span class="text-destructive">*</span></Label>
                                    <Input v-model="form.feeding_date" type="date" />
                                    <InputError :message="form.errors.feeding_date" />
                                </div>
                                <div class="grid gap-2">
                                    <Label>Waktu <span class="text-destructive">*</span></Label>
                                    <Input v-model="form.feeding_time" type="time" />
                                    <InputError :message="form.errors.feeding_time" />
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="grid gap-2">
                                    <Label>Sesi <span class="text-destructive">*</span></Label>
                                    <Select v-model="form.session">
                                        <SelectTrigger><SelectValue placeholder="Pilih sesi" /></SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="s in FEEDING_SESSION_OPTIONS" :key="s.value" :value="s.value">
                                                {{ s.label }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <InputError :message="form.errors.session" />
                                </div>
                                <div class="grid gap-2">
                                    <Label>Jumlah Pakan (kg) <span class="text-destructive">*</span></Label>
                                    <Input v-model="form.feed_qty_kg" type="number" min="0.01" step="0.01" placeholder="0.00" />
                                    <InputError :message="form.errors.feed_qty_kg" />
                                </div>
                            </div>

                            <div class="grid gap-2">
                                <Label>Foto Dokumentasi</Label>
                                <PhotoUpload v-model="form.photo" :existing-url="editingFeeding?.photo_url" />
                                <InputError :message="form.errors.photo" />
                            </div>

                            <div class="grid gap-2">
                                <Label>Catatan</Label>
                                <Input v-model="form.notes" placeholder="Catatan tambahan (opsional)" />
                                <InputError :message="form.errors.notes" />
                            </div>

                            <DialogFooter>
                                <DialogClose as-child>
                                    <Button type="button" variant="outline">Batal</Button>
                                </DialogClose>
                                <Button type="submit" :disabled="form.processing">
                                    {{ editingFeeding ? 'Simpan' : 'Tambah' }}
                                </Button>
                            </DialogFooter>
                        </form>
                    </DialogContent>
                </Dialog>
            </div>
        </div>
    </div>
</template>
