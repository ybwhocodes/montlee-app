<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { LMap, LTileLayer, LMarker, LPopup } from '@vue-leaflet/vue-leaflet';
import 'leaflet/dist/leaflet.css';
import {
    MapPin as MapPinIcon,
    Plus as PlusIcon,
    Pencil as PencilIcon,
    Trash2 as Trash2Icon,
    Search as SearchIcon,
    Map as MapIcon,
    List as ListIcon,
    Building2 as BuildingIcon,
    Circle as CircleIcon,
} from '@lucide/vue';
import type { Pond } from '@/Modules/Pond/types/pond';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Manajemen Kolam', href: '/ponds' },
        ],
    },
});

const props = defineProps<{
    ponds: { data: Pond[]; total: number };
    nextCode: string;
}>();

const search = ref('');
const statusFilter = ref('');
const activeTab = ref<'list' | 'map'>('list');

const filteredPonds = computed(() => {
    let result = props.ponds.data;
    if (search.value) {
        const q = search.value.toLowerCase();
        result = result.filter(
            (p) =>
                p.code.toLowerCase().includes(q) ||
                p.name.toLowerCase().includes(q) ||
                p.location?.toLowerCase().includes(q),
        );
    }
    if (statusFilter.value) {
        result = result.filter((p) => p.status === statusFilter.value);
    }
    return result;
});

const totalPonds = computed(() => props.ponds.total);
const activePonds = computed(
    () => props.ponds.data.filter((p) => p.status === 'ACTIVE').length,
);
const emptyPonds = computed(
    () => props.ponds.data.filter((p) => p.status === 'EMPTY').length,
);
const maintenancePonds = computed(
    () => props.ponds.data.filter((p) => p.status === 'MAINTENANCE').length,
);

const dialogOpen = ref(false);
const editingPond = ref<Pond | null>(null);
const mapRef = ref<any>(null);
const markers = ref<any[]>([]);

const form = useForm({
    code: '',
    name: '',
    location: '',
    latitude: '',
    longitude: '',
    size: '',
    capacity: 0,
    pond_type: '',
    status: 'EMPTY',
    notes: '',
});

const page = usePage();
const mapConfig = computed(() => (page.props as any).mapConfig ?? {});
const toValidNumber = (value: unknown, fallback: number) => {
    const number = Number(value);
    return Number.isFinite(number) ? number : fallback;
};
const configuredMapCenter = computed<[number, number]>(() => [
    toValidNumber(mapConfig.value.center_latitude, -6.2),
    toValidNumber(mapConfig.value.center_longitude, 106.816666),
]);
const configuredMapZoom = computed(() => toValidNumber(mapConfig.value.default_zoom, 13));
const selectedLat = ref<number | null>(null);
const selectedLng = ref<number | null>(null);
const mapCenter = ref<[number, number]>(configuredMapCenter.value);
const mapZoom = ref(configuredMapZoom.value);

function onMapReady(mapInstance: any) {
    mapInstance.on('click', (e: any) => {
        selectedLat.value = e.latlng.lat;
        selectedLng.value = e.latlng.lng;
        form.latitude = String(e.latlng.lat);
        form.longitude = String(e.latlng.lng);
        mapCenter.value = [e.latlng.lat, e.latlng.lng];
    });
}

const statusOptions = [
    { value: 'EMPTY', label: 'Kosong' },
    { value: 'ACTIVE', label: 'Aktif' },
    { value: 'MAINTENANCE', label: 'Maintenance' },
    { value: 'BROKEN', label: 'Rusak' },
];

function openCreate() {
    editingPond.value = null;
    form.reset();
    form.clearErrors();
    form.code = props.nextCode;
    form.name = '';
    form.location = '';
    form.latitude = '';
    form.longitude = '';
    form.size = '';
    form.capacity = 0;
    form.pond_type = '';
    form.status = 'EMPTY';
    form.notes = '';
    selectedLat.value = null;
    selectedLng.value = null;
    mapCenter.value = configuredMapCenter.value;
    mapZoom.value = configuredMapZoom.value;
    dialogOpen.value = true;
}

function openEdit(pond: Pond) {
    editingPond.value = pond;
    form.code = pond.code;
    form.name = pond.name;
    form.location = pond.location ?? '';
    form.latitude = pond.latitude != null ? String(pond.latitude) : '';
    form.longitude = pond.longitude != null ? String(pond.longitude) : '';
    form.size = pond.size ?? '';
    form.capacity = pond.capacity;
    form.pond_type = pond.pond_type ?? '';
    form.status = pond.status;
    form.notes = pond.notes ?? '';
    selectedLat.value = pond.latitude != null ? Number(pond.latitude) : null;
    selectedLng.value = pond.longitude != null ? Number(pond.longitude) : null;
    if (selectedLat.value && selectedLng.value) {
        mapCenter.value = [selectedLat.value, selectedLng.value];
    }
    form.clearErrors();
    dialogOpen.value = true;
}

function submitForm() {
    if (editingPond.value) {
        form.patch(`/ponds/${editingPond.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                dialogOpen.value = false;
                form.reset();
            },
        });
    } else {
        form.post('/ponds', {
            preserveScroll: true,
            onSuccess: () => {
                dialogOpen.value = false;
                form.reset();
            },
        });
    }
}

function deletePond(pond: Pond) {
    form.delete(`/ponds/${pond.id}`, {
        preserveScroll: true,
    });
}

function updateMarkers() {
    markers.value = filteredPonds.value
        .filter((p) => p.latitude && p.longitude)
        .map((p) => ({
            id: p.id,
            lat: Number(p.latitude),
            lng: Number(p.longitude),
            code: p.code,
            name: p.name,
            status: p.status,
        }));
}

watch(
    () => filteredPonds.value,
    updateMarkers,
    { immediate: true },
);

onMounted(() => {
    updateMarkers();
});

const statusConfig: Record<string, { variant: 'default' | 'secondary' | 'outline' | 'destructive'; label: string }> = {
    ACTIVE: { variant: 'default', label: 'Aktif' },
    EMPTY: { variant: 'secondary', label: 'Kosong' },
    MAINTENANCE: { variant: 'outline', label: 'Maintenance' },
    BROKEN: { variant: 'destructive', label: 'Rusak' },
};

const statCards = computed(() => [
    {
        label: 'Total Kolam',
        value: totalPonds.value,
        icon: BuildingIcon,
        iconClass: 'text-blue-600',
        valueClass: 'text-gray-900',
    },
    {
        label: 'Aktif',
        value: activePonds.value,
        icon: CircleIcon,
        iconClass: 'text-green-600',
        valueClass: 'text-green-600',
    },
    {
        label: 'Kosong',
        value: emptyPonds.value,
        icon: CircleIcon,
        iconClass: 'text-gray-400',
        valueClass: 'text-gray-600',
    },
    {
        label: 'Maintenance',
        value: maintenancePonds.value,
        icon: CircleIcon,
        iconClass: 'text-amber-500',
        valueClass: 'text-amber-600',
    },
]);
</script>

<template>
    <Head title="Manajemen Kolam" />

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6">
                <Heading
                    title="Manajemen Kolam"
                    description="Kelola data kolam budidaya dan lokasi GPS."
                />

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Card
                        v-for="(card, index) in statCards"
                        :key="index"
                        class="shadow-sm"
                    >
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium text-gray-500">
                                {{ card.label }}
                            </CardTitle>
                            <component :is="card.icon" class="h-5 w-5" :class="card.iconClass" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-3xl font-bold" :class="card.valueClass">
                                {{ card.value }}
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-3">
                        <div class="relative">
                            <SearchIcon class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                            <Input
                                v-model="search"
                                placeholder="Cari kode, nama, atau lokasi..."
                                class="w-full pl-9 sm:w-72"
                            />
                        </div>
                        <Select :model-value="statusFilter || '__all__'" @update:model-value="(v) => (statusFilter = v === '__all__' || v === null ? '' : String(v))">
                            <SelectTrigger class="w-full sm:w-44">
                                <SelectValue placeholder="Semua Status" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="__all__">Semua Status</SelectItem>
                                <SelectItem v-for="s in statusOptions" :key="s.value" :value="s.value">
                                    {{ s.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <Button @click="openCreate" class="w-full sm:w-auto">
                        <PlusIcon class="mr-2 h-4 w-4" />
                        Tambah Kolam
                    </Button>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-3">
                        <div class="flex items-center justify-between">
                            <div class="inline-flex items-center gap-1 rounded-lg bg-gray-100 p-0.5">
                                <button
                                    type="button"
                                    @click="activeTab = 'list'"
                                    :class="[
                                        'inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium transition-all',
                                        activeTab === 'list'
                                            ? 'bg-white text-gray-900 shadow-sm'
                                            : 'text-gray-500 hover:text-gray-700',
                                    ]"
                                >
                                    <ListIcon class="h-4 w-4" />
                                    Daftar
                                </button>
                                <button
                                    type="button"
                                    @click="activeTab = 'map'"
                                    :class="[
                                        'inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium transition-all',
                                        activeTab === 'map'
                                            ? 'bg-white text-gray-900 shadow-sm'
                                            : 'text-gray-500 hover:text-gray-700',
                                    ]"
                                >
                                    <MapIcon class="h-4 w-4" />
                                    Peta
                                </button>
                            </div>
                            <span v-if="filteredPonds.length > 0 && activeTab === 'list'" class="hidden text-sm text-gray-400 sm:inline">
                                {{ filteredPonds.length }} kolam
                            </span>
                        </div>
                    </div>

                    <div v-if="activeTab === 'list'">
                        <div
                            v-if="filteredPonds.length === 0"
                            class="flex flex-col items-center gap-3 py-20 px-6"
                        >
                            <BuildingIcon class="h-14 w-14 text-gray-300" />
                            <h3 class="text-lg font-semibold text-gray-900">Belum ada kolam</h3>
                            <p class="text-sm text-gray-500 max-w-sm text-center">
                                Belum ada data kolam yang ditemukan. Tambah kolam baru atau sesuaikan pencarian.
                            </p>
                            <Button @click="openCreate" class="mt-2">
                                <PlusIcon class="mr-2 h-4 w-4" />
                                Tambah Kolam
                            </Button>
                        </div>

                        <div v-else>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 whitespace-nowrap w-24">Kode</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Nama</th>
                                            <th scope="col" class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell w-24">Tipe</th>
                                            <th scope="col" class="hidden px-3 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell w-28">Kapasitas</th>
                                            <th scope="col" class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell w-24">Status</th>
                                            <th scope="col" class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell">Lokasi</th>
                                            <th scope="col" class="py-3.5 pl-3 pr-6 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 whitespace-nowrap w-24">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 bg-white">
                                        <tr
                                            v-for="pond in filteredPonds"
                                            :key="pond.id"
                                            class="transition-colors hover:bg-gray-50"
                                        >
                                            <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-mono font-medium text-gray-900">
                                                {{ pond.code }}
                                            </td>
                                            <td class="px-3 py-4 text-sm font-medium text-gray-700">
                                                <span class="truncate block max-w-56">{{ pond.name }}</span>
                                            </td>
                                            <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 sm:table-cell">
                                                {{ pond.pond_type ?? '-' }}
                                            </td>
                                            <td class="hidden whitespace-nowrap px-3 py-4 text-right text-sm tabular-nums text-gray-700 sm:table-cell">
                                                {{ pond.capacity?.toLocaleString() ?? '-' }}
                                            </td>
                                            <td class="hidden whitespace-nowrap px-3 py-4 sm:table-cell">
                                                <Badge
                                                    :variant="(statusConfig[pond.status]?.variant as any) ?? 'secondary'"
                                                >
                                                    {{ statusConfig[pond.status]?.label ?? pond.status }}
                                                </Badge>
                                            </td>
                                            <td class="hidden px-3 py-4 text-sm text-gray-500 md:table-cell">
                                                <span class="truncate block max-w-56">{{ pond.location ?? '-' }}</span>
                                            </td>
                                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                                <div class="inline-flex items-center gap-1">
                                                    <Button
                                                        variant="ghost"
                                                        size="icon"
                                                        class="h-8 w-8 text-gray-400 hover:text-gray-700 hover:bg-gray-100"
                                                        aria-label="Edit kolam"
                                                        @click="openEdit(pond)"
                                                    >
                                                        <PencilIcon class="h-4 w-4" />
                                                    </Button>
                                                    <Dialog>
                                                        <DialogTrigger as-child>
                                                            <Button
                                                                variant="ghost"
                                                                size="icon"
                                                                class="h-8 w-8 text-gray-400 hover:text-red-600 hover:bg-red-50"
                                                                aria-label="Hapus kolam"
                                                            >
                                                                <Trash2Icon class="h-4 w-4" />
                                                            </Button>
                                                        </DialogTrigger>
                                                        <DialogContent>
                                                            <DialogHeader>
                                                                <DialogTitle>Hapus Kolam</DialogTitle>
                                                                <DialogDescription>
                                                                    Yakin ingin menghapus kolam "{{ pond.name }}"?
                                                                    Tindakan ini tidak dapat dibatalkan.
                                                                </DialogDescription>
                                                            </DialogHeader>
                                                            <DialogFooter>
                                                                <DialogClose as-child>
                                                                    <Button variant="outline">Batal</Button>
                                                                </DialogClose>
                                                                <Button
                                                                    variant="destructive"
                                                                    @click="deletePond(pond)"
                                                                >
                                                                    Hapus
                                                                </Button>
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
                                    Menampilkan {{ filteredPonds.length }} dari {{ totalPonds }} kolam
                                </p>
                            </div>
                        </div>
                    </div>

                    <div v-if="activeTab === 'map'">
                        <div
                            v-if="filteredPonds.length === 0"
                            class="flex flex-col items-center gap-3 py-20 px-6"
                        >
                            <MapPinIcon class="h-14 w-14 text-gray-300" />
                            <h3 class="text-lg font-semibold text-gray-900">Belum ada kolam di peta</h3>
                            <p class="text-sm text-gray-500 max-w-sm text-center">
                                Tambah kolam dengan koordinat GPS untuk melihatnya di peta.
                            </p>
                        </div>

                        <div v-else>
                            <div class="h-[500px] w-full">
                                <LMap
                                    ref="mapRef"
                                    :zoom="configuredMapZoom"
                                    :center="configuredMapCenter"
                                    @update:zoom="() => {}"
                                    @update:center="() => {}"
                                >
                                    <LTileLayer
                                        attribution="&copy; OpenStreetMap contributors"
                                        url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                                    />
                                    <LMarker
                                        v-for="marker in markers"
                                        :key="marker.id"
                                        :lat-lng="[marker.lat, marker.lng]"
                                    >
                                        <LPopup>
                                            <div class="p-2 min-w-[160px]">
                                                <p class="font-semibold text-sm">{{ marker.code }}</p>
                                                <p class="text-xs text-gray-500 mt-0.5">{{ marker.name }}</p>
                                                <Badge
                                                    :variant="(statusConfig[marker.status]?.variant as any) ?? 'secondary'"
                                                    class="mt-1.5 inline-block text-xs"
                                                >
                                                    {{ statusConfig[marker.status]?.label ?? marker.status }}
                                                </Badge>
                                            </div>
                                        </LPopup>
                                    </LMarker>
                                </LMap>
                            </div>
                            <div class="border-t border-gray-200 bg-gray-50 px-6 py-3">
                                <p class="text-sm text-gray-500">
                                    {{ markers.length }} kolam ditampilkan. Klik marker untuk detail.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <Dialog v-model:open="dialogOpen">
        <DialogContent class="sm:max-w-[560px] max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle>
                    {{ editingPond ? 'Edit Kolam' : 'Tambah Kolam' }}
                </DialogTitle>
                <DialogDescription>
                    {{ editingPond ? 'Ubah detail kolam.' : 'Tambahkan kolam baru ke sistem.' }}
                </DialogDescription>
            </DialogHeader>
            <form @submit.prevent="submitForm" class="space-y-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="code">
                            Kode <span class="text-destructive">*</span>
                        </Label>
                        <Input id="code" v-model="form.code" placeholder="Otomatis" />
                        <InputError :message="form.errors.code" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="name">
                            Nama <span class="text-destructive">*</span>
                        </Label>
                        <Input id="name" v-model="form.name" placeholder="Nama kolam" />
                        <InputError :message="form.errors.name" />
                    </div>
                </div>
                <div class="grid gap-2">
                    <Label for="location">Lokasi</Label>
                    <Input id="location" v-model="form.location" placeholder="Alamat atau area" />
                </div>
                <div class="grid gap-2">
                    <Label>Lokasi GPS <span class="text-xs text-gray-400">(klik peta untuk pilih lokasi)</span></Label>
                    <div class="h-[260px] w-full overflow-hidden rounded-lg border border-gray-200">
                        <LMap
                            :zoom="mapZoom"
                            :center="mapCenter"
                            @ready="onMapReady"
                        >
                            <LTileLayer
                                attribution="&copy; OpenStreetMap contributors"
                                url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                            />
                            <LMarker v-if="selectedLat && selectedLng" :lat-lng="[selectedLat, selectedLng]">
                                <LPopup><div class="text-sm font-medium">{{ form.name || 'Lokasi' }}</div></LPopup>
                            </LMarker>
                        </LMap>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="grid gap-1">
                            <Label class="text-xs text-gray-500">Latitude</Label>
                            <Input :model-value="selectedLat?.toFixed(6) ?? ''" readonly class="bg-gray-50 text-xs font-mono" />
                            <InputError :message="form.errors.latitude" />
                        </div>
                        <div class="grid gap-1">
                            <Label class="text-xs text-gray-500">Longitude</Label>
                            <Input :model-value="selectedLng?.toFixed(6) ?? ''" readonly class="bg-gray-50 text-xs font-mono" />
                            <InputError :message="form.errors.longitude" />
                        </div>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="size">Ukuran</Label>
                        <Input id="size" v-model="form.size" placeholder="Misal: 10x20m" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="capacity">
                            Kapasitas <span class="text-destructive">*</span>
                        </Label>
                        <Input
                            id="capacity"
                            v-model="form.capacity"
                            type="number"
                            min="1"
                            placeholder="Misal: 10000"
                        />
                        <InputError :message="form.errors.capacity" />
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="pond_type">Tipe</Label>
                        <Input id="pond_type" v-model="form.pond_type" placeholder="Beton, Terpal, dll" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="status">
                            Status <span class="text-destructive">*</span>
                        </Label>
                        <Select v-model="form.status">
                            <SelectTrigger id="status">
                                <SelectValue placeholder="Pilih status" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="s in statusOptions"
                                    :key="s.value"
                                    :value="s.value"
                                >
                                    {{ s.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.status" />
                    </div>
                </div>
                <div class="grid gap-2">
                    <Label for="notes">Catatan</Label>
                    <Input
                        id="notes"
                        v-model="form.notes"
                        type="textarea"
                        rows="3"
                        placeholder="Catatan tambahan"
                    />
                </div>
                <DialogFooter>
                    <DialogClose as-child>
                        <Button type="button" variant="outline">Batal</Button>
                    </DialogClose>
                    <Button type="submit" :disabled="form.processing">
                        {{ editingPond ? 'Simpan' : 'Tambah' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
