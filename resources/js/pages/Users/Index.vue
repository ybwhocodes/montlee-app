<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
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
import {
    Users as UsersIcon,
    UserCheck,
    UserX,
    UserPlus,
    Pencil,
    Trash2,
    Search,
    Shield,
} from '@lucide/vue';
import type { User } from '@/Modules/User/types/user';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Manajemen Pengguna', href: '/users' },
        ],
    },
});

const props = defineProps<{
    users: { data: User[]; total: number };
    roles: { id: number; name: string }[];
}>();

const search = ref('');
const roleFilter = ref('');

const filteredUsers = computed(() => {
    let result = props.users.data;
    if (search.value) {
        const q = search.value.toLowerCase();
        result = result.filter(
            (u) =>
                u.name.toLowerCase().includes(q) ||
                u.email.toLowerCase().includes(q),
        );
    }
    if (roleFilter.value) {
        result = result.filter(
            (u) => u.role?.name === roleFilter.value,
        );
    }
    return result;
});

const totalUsers = computed(() => props.users.total);
const activeUsers = computed(
    () => props.users.data.filter((u) => u.status).length,
);
const inactiveUsers = computed(
    () => props.users.data.filter((u) => !u.status).length,
);

const dialogOpen = ref(false);
const editingUser = ref<User | null>(null);

const form = useForm({
    _method: '',
    name: '',
    email: '',
    phone: '',
    password: '',
    role_id: '',
    status: true,
});

function openCreate() {
    editingUser.value = null;
    form.reset();
    form.clearErrors();
    dialogOpen.value = true;
}

function openEdit(user: User) {
    editingUser.value = user;
    form._method = 'PATCH';
    form.name = user.name;
    form.email = user.email;
    form.phone = user.phone ?? '';
    form.password = '';
    form.role_id = String(user.role_id);
    form.status = user.status;
    form.clearErrors();
    dialogOpen.value = true;
}

function submitForm() {
    if (editingUser.value) {
        form.patch(`/users/${editingUser.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                dialogOpen.value = false;
                form.reset();
            },
        });
    } else {
        form.post('/users', {
            preserveScroll: true,
            onSuccess: () => {
                dialogOpen.value = false;
                form.reset();
            },
        });
    }
}

function deleteUser(user: User) {
    form.delete(`/users/${user.id}`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Manajemen Pengguna" />

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6">
                <Heading
                    title="Manajemen Pengguna"
                    description="Kelola pengguna dan role akses."
                />

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium">Total Users</CardTitle>
                            <UsersIcon class="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">{{ totalUsers }}</div>
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium">Active</CardTitle>
                            <UserCheck class="h-4 w-4 text-green-600" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold text-green-600">
                                {{ activeUsers }}
                            </div>
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium">Inactive</CardTitle>
                            <UserX class="h-4 w-4 text-red-600" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold text-red-600">
                                {{ inactiveUsers }}
                            </div>
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between pb-2">
                            <CardTitle class="text-sm font-medium">Roles</CardTitle>
                            <Shield class="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">{{ roles.length }}</div>
                        </CardContent>
                    </Card>
                </div>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <div class="relative">
                            <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                            <Input
                                v-model="search"
                                placeholder="Search users..."
                                class="w-full pl-9 sm:w-64"
                            />
                        </div>
                        <Select :model-value="roleFilter || '__all__'" @update:model-value="(v) => (roleFilter = v === '__all__' || v === null ? '' : String(v))">
                            <SelectTrigger class="w-full sm:w-40">
                                <SelectValue placeholder="All Roles" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="__all__">All Roles</SelectItem>
                                <SelectItem
                                    v-for="role in roles"
                                    :key="role.id"
                                    :value="role.name"
                                >
                                    {{ role.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <Button @click="openCreate" class="w-full sm:w-auto">
                        <UserPlus class="mr-2 h-4 w-4" />
                        Add User
                    </Button>
                </div>

                <div
                    v-if="filteredUsers.length === 0"
                    class="flex flex-col items-center gap-3 py-20"
                >
                    <UsersIcon class="h-14 w-14 text-gray-300" />
                    <h3 class="text-lg font-semibold text-gray-900">Belum ada pengguna</h3>
                    <p class="text-sm text-gray-500 max-w-sm text-center">
                        Belum ada data pengguna yang ditemukan. Tambah pengguna baru atau sesuaikan pencarian.
                    </p>
                </div>

                <div v-else class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 whitespace-nowrap">Nama</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Email</th>
                                    <th scope="col" class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell whitespace-nowrap w-24">Role</th>
                                    <th scope="col" class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 sm:table-cell whitespace-nowrap w-24">Status</th>
                                    <th scope="col" class="hidden px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 md:table-cell whitespace-nowrap w-32">Login</th>
                                    <th scope="col" class="py-3.5 pl-3 pr-6 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 whitespace-nowrap w-24">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                <tr
                                    v-for="user in filteredUsers"
                                    :key="user.id"
                                    class="transition-colors hover:bg-gray-50"
                                >
                                    <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-medium text-gray-900">
                                        {{ user.name }}
                                    </td>
                                    <td class="px-3 py-4 text-sm text-gray-500">
                                        <span class="truncate block max-w-64">{{ user.email }}</span>
                                    </td>
                                    <td class="hidden whitespace-nowrap px-3 py-4 sm:table-cell">
                                        <Badge variant="secondary">
                                            {{ user.role?.name ?? '-' }}
                                        </Badge>
                                    </td>
                                    <td class="hidden whitespace-nowrap px-3 py-4 sm:table-cell">
                                        <Badge :variant="user.status ? 'default' : 'destructive'">
                                            {{ user.status ? 'Active' : 'Inactive' }}
                                        </Badge>
                                    </td>
                                    <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 md:table-cell">
                                        {{ user.last_login_at ? new Date(user.last_login_at).toLocaleDateString() : '-' }}
                                    </td>
                                    <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                class="h-8 w-8 text-gray-400 hover:text-gray-700 hover:bg-gray-100"
                                                aria-label="Edit pengguna"
                                                @click="openEdit(user)"
                                            >
                                                <Pencil class="h-4 w-4" />
                                            </Button>
                                            <Dialog>
                                                <DialogTrigger as-child>
                                                    <Button
                                                        variant="ghost"
                                                        size="icon"
                                                        class="h-8 w-8 text-gray-400 hover:text-red-600 hover:bg-red-50"
                                                        aria-label="Hapus pengguna"
                                                    >
                                                        <Trash2 class="h-4 w-4" />
                                                    </Button>
                                                </DialogTrigger>
                                                <DialogContent>
                                                    <DialogHeader>
                                                        <DialogTitle>Hapus Pengguna</DialogTitle>
                                                        <DialogDescription>
                                                            Yakin ingin menghapus pengguna "{{ user.name }}"?
                                                            Tindakan ini tidak dapat dibatalkan.
                                                        </DialogDescription>
                                                    </DialogHeader>
                                                    <DialogFooter>
                                                        <DialogClose as-child>
                                                            <Button variant="outline">Batal</Button>
                                                        </DialogClose>
                                                        <Button
                                                            variant="destructive"
                                                            @click="deleteUser(user)"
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
                            Menampilkan {{ filteredUsers.length }} dari {{ totalUsers }} pengguna
                        </p>
                    </div>
                </div>

                <Dialog v-model:open="dialogOpen">
                    <DialogContent class="sm:max-w-[500px]">
                        <DialogHeader>
                            <DialogTitle>
                                {{ editingUser ? 'Edit Pengguna' : 'Tambah Pengguna' }}
                            </DialogTitle>
                            <DialogDescription>
                                {{ editingUser ? 'Ubah detail pengguna.' : 'Tambahkan pengguna baru ke sistem.' }}
                            </DialogDescription>
                        </DialogHeader>
                        <form @submit.prevent="submitForm" class="space-y-4">
                            <div class="grid gap-2">
                                <Label for="name">
                                    Nama <span class="text-destructive">*</span>
                                </Label>
                                <Input id="name" v-model="form.name" placeholder="Nama lengkap" />
                                <InputError :message="form.errors.name" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="email">
                                    Email <span class="text-destructive">*</span>
                                </Label>
                                <Input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    placeholder="nama@email.com"
                                />
                                <InputError :message="form.errors.email" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="phone">Telepon</Label>
                                <Input id="phone" v-model="form.phone" placeholder="Nomor telepon" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="password">
                                    {{ editingUser ? 'Password Baru (opsional)' : 'Password' }}
                                    <span v-if="!editingUser" class="text-destructive">*</span>
                                </Label>
                                <Input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    placeholder="Password"
                                />
                                <InputError :message="form.errors.password" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="role">
                                    Role <span class="text-destructive">*</span>
                                </Label>
                                <Select v-model="form.role_id">
                                    <SelectTrigger id="role">
                                        <SelectValue placeholder="Pilih role" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="role in roles"
                                            :key="role.id"
                                            :value="String(role.id)"
                                        >
                                            {{ role.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.role_id" />
                            </div>
                            <DialogFooter>
                                <DialogClose as-child>
                                    <Button type="button" variant="outline">Batal</Button>
                                </DialogClose>
                                <Button type="submit" :disabled="form.processing">
                                    {{ editingUser ? 'Simpan' : 'Tambah' }}
                                </Button>
                            </DialogFooter>
                        </form>
                    </DialogContent>
                </Dialog>
            </div>
        </div>
    </div>
</template>
