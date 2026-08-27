<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import { Camera, Image as ImageIcon, X } from '@lucide/vue';
import { Button } from '@/components/ui/button';

const props = defineProps<{
    modelValue: File | null;
    existingUrl?: string | null;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: File | null): void;
}>();

const videoRef = ref<HTMLVideoElement | null>(null);
const canvasRef = ref<HTMLCanvasElement | null>(null);
const previewUrl = ref<string | null>(props.existingUrl || null);
const isCameraActive = ref(false);
const isCameraLoading = ref(false);
let mediaStream: MediaStream | null = null;

function handleFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        emit('update:modelValue', file);
        previewUrl.value = URL.createObjectURL(file);
    }
}

async function startCamera() {
    if (!navigator.mediaDevices?.getUserMedia) {
        alert('Browser tidak mendukung akses kamera.');
        return;
    }

    isCameraActive.value = true;
    isCameraLoading.value = true;

    try {
        let stream: MediaStream | null = null;

        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        } catch {
            stream = await navigator.mediaDevices.getUserMedia({ video: true });
        }

        if (videoRef.value) {
            videoRef.value.srcObject = stream;
        }

        mediaStream = stream;
        isCameraLoading.value = false;
    } catch (err) {
        console.error('Camera error:', err);
        alert('Tidak dapat mengakses kamera.');
        isCameraActive.value = false;
        isCameraLoading.value = false;
    }
}

function stopCamera() {
    if (mediaStream) {
        mediaStream.getTracks().forEach(track => track.stop());
        mediaStream = null;
    }
    isCameraActive.value = false;
}

function capturePhoto() {
    if (videoRef.value && canvasRef.value) {
        const video = videoRef.value;
        const canvas = canvasRef.value;
        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;

        const context = canvas.getContext('2d');
        if (context) {
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            canvas.toBlob((blob) => {
                if (blob) {
                    const file = new File([blob], `capture-${Date.now()}.jpg`, { type: 'image/jpeg' });
                    emit('update:modelValue', file);
                    previewUrl.value = URL.createObjectURL(file);
                    stopCamera();
                }
            }, 'image/jpeg');
        }
    }
}

function clearPhoto() {
    emit('update:modelValue', null);
    previewUrl.value = null;
}

onBeforeUnmount(() => {
    stopCamera();
});
</script>

<template>
    <div class="space-y-4">
        <div v-if="previewUrl" class="relative overflow-hidden rounded-lg border border-gray-200 bg-gray-50 aspect-video flex items-center justify-center">
            <img :src="previewUrl" class="max-h-full object-contain" alt="Preview" />
            <Button type="button" variant="destructive" size="icon" class="absolute top-2 right-2 h-8 w-8 rounded-full" @click="clearPhoto">
                <X class="h-4 w-4" />
            </Button>
        </div>

        <div v-else class="space-y-4">
            <div v-show="isCameraActive" class="relative overflow-hidden rounded-lg border border-gray-200 bg-black aspect-video flex items-center justify-center">
                <video ref="videoRef" class="w-full h-full object-cover" autoplay muted playsinline></video>
                <canvas ref="canvasRef" class="hidden"></canvas>

                <div v-if="isCameraLoading" class="absolute inset-0 flex items-center justify-center">
                    <p class="text-sm text-white/70">Mengakses kamera...</p>
                </div>

                <div v-show="!isCameraLoading" class="absolute bottom-4 left-0 right-0 flex justify-center gap-4">
                    <Button type="button" variant="outline" class="bg-white/80 backdrop-blur" @click="stopCamera">Batal</Button>
                    <Button type="button" class="bg-blue-600 hover:bg-blue-700" @click="capturePhoto">Ambil Foto</Button>
                </div>
            </div>

            <div v-show="!isCameraActive" class="flex flex-col gap-2 sm:flex-row">
                <label class="flex-1 cursor-pointer">
                    <div class="flex items-center justify-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <ImageIcon class="h-4 w-4" />
                        <span>Upload Foto</span>
                    </div>
                    <input type="file" accept="image/*" class="sr-only" @change="handleFileChange" />
                </label>

                <Button type="button" variant="outline" class="flex-1 gap-2" @click="startCamera">
                    <Camera class="h-4 w-4" />
                    <span>Kamera</span>
                </Button>
            </div>
        </div>
    </div>
</template>
