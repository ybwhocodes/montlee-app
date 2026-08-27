<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Bell, Check, Trash2 } from '@lucide/vue';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { DropdownMenu, DropdownMenuContent, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import type { Notification, NotificationType } from '@/Modules/Notification/types/notification';

type Props = { initialUnread?: number };
const props = withDefaults(defineProps<Props>(), { initialUnread: 0 });

const unread = ref<number>(props.initialUnread);
const items = ref<Notification[]>([]);
const isOpen = ref(false);
const isLoading = ref(false);
let pollHandle: ReturnType<typeof setInterval> | null = null;

const TYPE_META: Record<NotificationType, { label: string; class: string }> = {
    FEEDING: { label: 'Pakan', class: 'bg-blue-100 text-blue-700' },
    BATCH: { label: 'Batch', class: 'bg-purple-100 text-purple-700' },
    HARVEST: { label: 'Panen', class: 'bg-amber-100 text-amber-700' },
    SYSTEM: { label: 'Sistem', class: 'bg-gray-100 text-gray-700' },
    ALERT: { label: 'Peringatan', class: 'bg-red-100 text-red-700' },
};

function timeAgo(iso: string): string {
    const date = new Date(iso);
    const diff = Math.floor((Date.now() - date.getTime()) / 1000);
    if (diff < 60) return 'baru saja';
    if (diff < 3600) return `${Math.floor(diff / 60)} menit`;
    if (diff < 86400) return `${Math.floor(diff / 3600)} jam`;
    return `${Math.floor(diff / 86400)} hari`;
}

async function fetchLatest() {
    try {
        const res = await fetch('/notifications/latest', {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) return;
        const data = await res.json();
        unread.value = data.unread;
        items.value = data.items;
    } catch {
        // silent
    }
}

async function fetchUnreadCount() {
    try {
        const res = await fetch('/notifications/unread-count', {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) return;
        const data = await res.json();
        unread.value = data.unread;
    } catch {
        // silent
    }
}

function handleOpenChange(open: boolean) {
    isOpen.value = open;
    if (open) {
        isLoading.value = true;
        fetchLatest().finally(() => (isLoading.value = false));
    }
}

function markAsRead(notif: Notification) {
    router.post(`/notifications/${notif.id}/mark-read`, {}, {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
            unread.value = Math.max(0, unread.value - 1);
        },
    });
}

function markAllRead() {
    router.post('/notifications/mark-all-read', {}, {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
            unread.value = 0;
            items.value = items.value.map((n) => ({ ...n, is_read: true, read_at: new Date().toISOString() }));
        },
    });
}

function destroy(notif: Notification) {
    router.delete(`/notifications/${notif.id}`, {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
            items.value = items.value.filter((n) => n.id !== notif.id);
            if (!notif.is_read) unread.value = Math.max(0, unread.value - 1);
        },
    });
}

onMounted(() => {
    pollHandle = setInterval(fetchUnreadCount, 60_000);
});

onBeforeUnmount(() => {
    if (pollHandle) clearInterval(pollHandle);
});
</script>

<template>
    <DropdownMenu :open="isOpen" @update:open="handleOpenChange">
        <DropdownMenuTrigger as-child>
            <Button variant="ghost" size="icon" class="group relative h-9 w-9 cursor-pointer" aria-label="Notifikasi">
                <Bell class="size-5 opacity-80 group-hover:opacity-100" />
                <span
                    v-if="unread > 0"
                    class="absolute right-1 top-1 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white"
                >
                    {{ unread > 9 ? '9+' : unread }}
                </span>
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end" class="w-96 p-0">
            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Notifikasi</h3>
                    <p class="text-xs text-gray-500">{{ unread }} belum dibaca</p>
                </div>
                <Button
                    v-if="unread > 0"
                    variant="ghost"
                    size="sm"
                    class="h-7 px-2 text-xs text-blue-600 hover:bg-blue-50"
                    @click="markAllRead"
                >
                    <Check class="mr-1 h-3 w-3" />Tandai semua
                </Button>
            </div>
            <div class="max-h-96 overflow-y-auto">
                <div v-if="isLoading" class="px-4 py-8 text-center text-sm text-gray-500">Memuat...</div>
                <div v-else-if="items.length === 0" class="px-4 py-10 text-center">
                    <Bell class="mx-auto h-10 w-10 text-gray-300" />
                    <p class="mt-2 text-sm text-gray-500">Tidak ada notifikasi</p>
                </div>
                <ul v-else class="divide-y divide-gray-100">
                    <li
                        v-for="notif in items"
                        :key="notif.id"
                        :class="[
                            'group relative px-4 py-3 hover:bg-gray-50',
                            !notif.is_read && 'bg-blue-50/40',
                        ]"
                    >
                        <div class="flex items-start gap-3">
                            <span
                                :class="['mt-0.5 inline-flex shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider', TYPE_META[notif.type].class]"
                            >
                                {{ TYPE_META[notif.type].label }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ notif.title }}</p>
                                <p class="mt-0.5 line-clamp-2 text-xs text-gray-600">{{ notif.description }}</p>
                                <p class="mt-1 text-[10px] uppercase tracking-wider text-gray-400">{{ timeAgo(notif.created_at) }}</p>
                            </div>
                        </div>
                        <div class="mt-2 flex justify-end gap-1">
                            <Button
                                v-if="!notif.is_read"
                                variant="ghost"
                                size="sm"
                                class="h-6 px-2 text-[11px] text-gray-500 hover:bg-gray-100 hover:text-gray-700"
                                @click="markAsRead(notif)"
                            >
                                Tandai dibaca
                            </Button>
                            <Button
                                variant="ghost"
                                size="icon"
                                class="h-6 w-6 text-gray-400 hover:bg-red-50 hover:text-red-600"
                                aria-label="Hapus notifikasi"
                                @click="destroy(notif)"
                            >
                                <Trash2 class="h-3 w-3" />
                            </Button>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="border-t border-gray-100 px-4 py-2 text-center">
                <Link href="/notifications" class="text-xs font-semibold text-blue-600 hover:text-blue-800" @click="isOpen = false">Lihat semua notifikasi →</Link>
            </div>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
