<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineOptions({ layout: { breadcrumbs: [{ title: 'Konfigurasi Peta', href: '/map-configurations' }] } });

const props = defineProps<{
    configuration: {
        center_latitude: string | number;
        center_longitude: string | number;
        default_zoom: number;
    };
}>();

const form = useForm({
    center_latitude: String(props.configuration.center_latitude),
    center_longitude: String(props.configuration.center_longitude),
    default_zoom: props.configuration.default_zoom,
});

function submit() {
    form.patch('/map-configurations', { preserveScroll: true });
}
</script>

<template>
    <Head title="Konfigurasi Peta" />
    <div class="px-4 py-6 sm:px-6 lg:px-8"><div class="mx-auto max-w-3xl"><div class="flex flex-col gap-6">
        <Heading title="Konfigurasi Peta" description="Atur titik tengah dan zoom default untuk semua peta." />
        <Card class="shadow-sm">
            <CardHeader><CardTitle>Pengaturan Peta</CardTitle></CardHeader>
            <CardContent>
                <form class="space-y-5" @submit.prevent="submit">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="grid gap-2"><Label>Latitude Tengah</Label><Input v-model="form.center_latitude" type="number" step="any" /><InputError :message="form.errors.center_latitude" /></div>
                        <div class="grid gap-2"><Label>Longitude Tengah</Label><Input v-model="form.center_longitude" type="number" step="any" /><InputError :message="form.errors.center_longitude" /></div>
                    </div>
                    <div class="grid gap-2"><Label>Zoom Default</Label><Input v-model="form.default_zoom" type="number" min="1" max="20" /><InputError :message="form.errors.default_zoom" /></div>
                    <div class="flex justify-end"><Button type="submit" :disabled="form.processing">Simpan Konfigurasi</Button></div>
                </form>
            </CardContent>
        </Card>
    </div></div></div>
</template>
