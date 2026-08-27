<script setup lang="ts">
import { computed, nextTick, ref, watch } from 'vue';
import { Camera, Trash2, X } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';

const props = defineProps<{
    modelValue?: (File | string)[];
    existingUrl?: string; // legacy single URL support
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: (File | string)[]): void;
}>();

const isCameraActive = ref(false);
const videoRef = ref<HTMLVideoElement | null>(null);
const canvasRef = ref<HTMLCanvasElement | null>(null);
const capturedPhotos = ref<string[]>([]);
const uploadedFiles = ref<File[]>([]);

const photoUrls = computed(() => {
    const urls: (string | File)[] = [];
    
    if (props.existingUrl && !props.modelValue?.length) {
        urls.push(props.existingUrl);
    }
    
    if (props.modelValue) {
        props.modelValue.forEach((item) => {
            if (typeof item === 'string' || item instanceof String) {
                urls.push(item as string);
            } else if (item instanceof File) {
                urls.push(item);
            }
        });
    }
    
    return urls;
});

const hasPhotos = computed(() => 
    photoUrls.value.length > 0 || 
    uploadedFiles.value.length > 0 || 
    capturedPhotos.value.length > 0
);

function formatFileSize(bytes: number): string {
    if (bytes < 1024) {
        return bytes + ' B';
    }

    if (bytes < 1024 * 1024) {
        return (bytes / 1024).toFixed(1) + ' KB';
    }

    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}

async function handleFileChange(e: Event) {
    const input = e.target as HTMLInputElement;

    if (input.files) {
        for (const file of Array.from(input.files)) {
            if (file.size > 5 * 1024 * 1024) {
                alert('Foto terlalu besar. Maksimal 5MB per foto.');
                continue;
            }

            uploadedFiles.value.push(file);
        }

        updateModel();
    }
}

async function capturePhoto() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ 
            video: { facingMode: 'environment' } 
        });
        
        if (videoRef.value) {
            videoRef.value.srcObject = stream;
            videoRef.value.play();
            isCameraActive.value = true;
            await nextTick();
        }
    } catch (err) {
        console.error('Error accessing camera:', err);
        alert('Tidak dapat mengakses kamera. Pastikan izin kamera diaktifkan.');
    }
}

function stopCamera() {
    if (videoRef.value && videoRef.value.srcObject) {
        const tracks = (videoRef.value.srcObject as MediaStream).getTracks();
        tracks.forEach(track => track.stop());
        videoRef.value.srcObject = null;
    }

    isCameraActive.value = false;
}

function takePicture() {
    if (!videoRef.value || !canvasRef.value) {
        return;
    }
    
    const context = canvasRef.value.getContext('2d');

    if (!context) {
        return;
    }
    
    context.drawImage(videoRef.value, 0, 0, 640, 480);
    const dataUrl = canvasRef.value.toDataURL('image/jpeg', 0.8);
    capturedPhotos.value.push(dataUrl);
    stopCamera();
    updateModel();
}

function removeCapturedPhoto(index: number) {
    capturedPhotos.value.splice(index, 1);
    updateModel();
}

function removeUploadedFile(index: number) {
    uploadedFiles.value.splice(index, 1);
    updateModel();
}

function removeLegacyPhoto() {
    // Remove legacy photo and keep only new ones
    uploadedFiles.value = [];
    capturedPhotos.value = [];
    updateModel();
}

function updateModel() {
    const result: (File | string)[] = [];
    
    // Legacy photo (single) - will be removed when new photos added
    if (props.existingUrl && !hasPhotos.value) {
        result.push(props.existingUrl);
    }
    
    // Uploaded files
    uploadedFiles.value.forEach(file => result.push(file));
    
    // Captured photos
    capturedPhotos.value.forEach(url => result.push(url));
    
    emit('update:modelValue', result);
}

watch(() => [uploadedFiles.value.length, capturedPhotos.value.length], () => {
    updateModel();
}, { deep: true });
</script>

<template>
    <div class="space-y-3">
        <!-- Preview Area -->
        <div v-if="hasPhotos" class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Legacy Photo -->
            <div v-if="existingUrl && uploadedFiles.length === 0 && capturedPhotos.length === 0" class="relative group">
                <img :src="existingUrl" alt="Foto panen" class="rounded-lg object-cover h-32 w-full" />
                <button 
                    @click="removeLegacyPhoto()"
                    class="absolute top-1 right-1 p-1 rounded-full bg-red-500 text-white opacity-0 group-hover:opacity-100 transition-opacity"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>
            
            <!-- Uploaded Files -->
            <div v-for="(file, index) in uploadedFiles" :key="'file-' + index" class="relative group">
                <div class="rounded-lg overflow-hidden border h-32 flex items-center justify-center bg-gray-50">
                    <span class="text-xs text-gray-500 text-center px-2">{{ file.name }}<br/>{{ formatFileSize(file.size) }}</span>
                </div>
                <button 
                    @click="removeUploadedFile(index)"
                    class="absolute top-1 right-1 p-1 rounded-full bg-red-500 text-white opacity-0 group-hover:opacity-100 transition-opacity"
                >
                    <Trash2 class="h-4 w-4" />
                </button>
            </div>
            
            <!-- Captured Photos -->
            <div v-for="(url, index) in capturedPhotos" :key="'captured-' + index" class="relative group">
                <img :src="url" alt="Foto" class="rounded-lg object-cover h-32 w-full" />
                <button 
                    @click="removeCapturedPhoto(index)"
                    class="absolute top-1 right-1 p-1 rounded-full bg-red-500 text-white opacity-0 group-hover:opacity-100 transition-opacity"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>
        </div>
        
        <!-- No Photos State -->
        <div v-else class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
            <p class="text-sm text-gray-500">Belum ada foto</p>
        </div>
        
        <!-- Upload Controls -->
        <div class="flex flex-wrap gap-2">
            <!-- File Upload -->
            <Label for="photo-upload" class="cursor-pointer">
                <Button type="button" variant="outline">
                    📁 Pilih Foto
                </Button>
            </Label>
            <input
                id="photo-upload"
                ref="fileInputRef"
                type="file"
                accept="image/*"
                multiple
                class="hidden"
                @change="handleFileChange"
            />
            
            <!-- Camera Button -->
            <Button type="button" variant="outline" @click="capturePhoto()">
                <Camera class="mr-2 h-4 w-4" /> Kamera
            </Button>
            
            <!-- Clear All -->
            <Button 
                v-if="hasPhotos"
                type="button" 
                variant="ghost" 
                size="sm"
                @click="uploadFiles = []; capturedPhotos = []; updateModel()"
            >
                Hapus Semua
            </Button>
        </div>
        
        <!-- Video Capture Interface -->
        <div v-if="isCameraActive" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">
            <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-auto">
                <div class="p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold">Ambil Foto Panen</h3>
                        <Button variant="ghost" size="sm" @click="stopCamera()">Batal</Button>
                    </div>
                    
                    <div class="aspect-video bg-gray-900 rounded-lg overflow-hidden">
                        <video ref="videoRef" autoplay playsinline class="w-full h-full object-contain"></video>
                        <canvas ref="canvasRef" class="hidden"></canvas>
                    </div>
                    
                    <div class="mt-4 flex justify-center">
                        <Button @click="takePicture()" size="lg">
                            📸 Ambil Foto
                        </Button>
                    </div>
                    
                    <p class="text-xs text-gray-500 mt-2 text-center">
                        Gunakan kamera belakang untuk hasil terbaik
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.video-container {
    position: relative;
    aspect-ratio: 16 / 9;
    background: #000;
    border-radius: 0.5rem;
    overflow: hidden;
}
</style>
