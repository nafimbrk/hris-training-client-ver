

<template>
    <DashboardLayout>
    <div class="min-h-screen bg-gray-50">
        <!-- Header Section -->
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <h1 class="text-4xl font-bold text-gray-900">Upload Dokumentasi</h1>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Upload Form Section -->
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <form @submit.prevent="submitForm" class="space-y-6">
                    <!-- File Upload Area -->
                    <div class="flex flex-col items-center justify-center p-12 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 transition cursor-pointer bg-gray-50"
                        @click="$refs.fileInput.click()" @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false" @drop.prevent="handleDrop">
                        <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                        </svg>
                        <input ref="fileInput" type="file" @change="handleFileSelect"
                            accept=".jpg,.jpeg,.png,.gif,.mp4,.mpeg" class="hidden" />
                        <p class="text-gray-700 text-center mb-2">
                            <span class="font-semibold">Silahkan pilih file Foto/Video.</span> <span
                                class="text-gray-500">*Max : Video 50MB, Foto 5MB</span>
                        </p>
                        <p v-if="selectedFile" class="text-green-600 text-sm mt-2">
                            ✓ {{ selectedFile.name }}
                        </p>
                    </div>

                    <!-- Hidden File Input -->
                    <input type="file" ref="fileInput" accept=".jpg,.jpeg,.png,.gif,.mp4,.mpeg" class="hidden"
                        @change="handleFileSelect" />

                    <!-- File Button -->
                    <div class="flex justify-center">
                        <button type="button" @click="$refs.fileInput.click()"
                            class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                            Pilih File
                        </button>
                    </div>

                    <!-- Tipe Konten -->
                    <div>
                        <label for="tipe_konten" class="block text-sm font-medium text-gray-700 mb-2">
                            Tipe Konten <span class="text-red-500">*</span>
                        </label>
                        <select id="tipe_konten" v-model="form.tipe_konten"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Tipe Konten --</option>
                            <option value="foto">Foto</option>
                            <option value="video">Video</option>
                        </select>
                    </div>

                    <!-- Error Messages -->
                    <div v-if="form.errors.file" class="text-red-600 text-sm">
                        {{ form.errors.file }}
                    </div>
                    <div v-if="form.errors.tipe_konten" class="text-red-600 text-sm">
                        {{ form.errors.tipe_konten }}
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-center">
                        <button type="submit" :disabled="!selectedFile || !form.tipe_konten || form.processing"
                            class="px-8 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            {{ form.processing ? 'Uploading...' : 'Submit' }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex gap-4">
                    <input v-model="filters.search" type="text" placeholder="Cari nama file atau uploader..."
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                    <select v-model="filters.per_page"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <button @click="applyFilters"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Filter
                    </button>
                </div>
            </div>

            <!-- Files Table -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div v-if="dokumentasis.data.length > 0" class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b border-gray-200">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    No</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Nama File</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Tipe Konten</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Ukuran</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Tipe File</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Diupload Oleh</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Tanggal Upload</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="(dokumentasi, index) in dokumentasis.data" :key="dokumentasi.id"
                                class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ (dokumentasis.current_page - 1) * dokumentasis.per_page + index + 1 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                    {{ dokumentasi.nama_file }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <span
                                        :class="['px-3 py-1 rounded-full text-xs font-semibold', dokumentasi.tipe_konten === 'foto' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800']">
                                        {{ dokumentasi.tipe_konten.charAt(0).toUpperCase() +
                                            dokumentasi.tipe_konten.slice(1) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ formatFileSize(dokumentasi.file_size) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ dokumentasi.file_type.toUpperCase() }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ dokumentasi.uploaded_by }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ formatDate(dokumentasi.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex gap-2">
                                        <button @click="downloadFile(dokumentasi)"
                                            class="text-blue-600 hover:text-blue-900 font-semibold">
                                            Download
                                        </button>
                                        <button @click="deleteFile(dokumentasi.id)"
                                            class="text-red-600 hover:text-red-900 font-semibold">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- No Data Message -->
                <div v-else class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <p class="mt-4 text-gray-600">Belum ada file dokumentasi yang diupload</p>
                </div>

                <!-- Pagination -->
                <div v-if="dokumentasis && dokumentasis.last_page > 1"
                    class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            Menampilkan {{ dokumentasis.from }} hingga {{ dokumentasis.to }} dari {{ dokumentasis.total
                            }} file
                        </div>
                        <div class="flex gap-1" v-if="dokumentasis.links">
                            <Link v-for="(link, index) in dokumentasis.links" :key="index" :href="link.url || '#'"
                                v-html="link.label" :class="[
                                    'px-3 py-1 border text-sm rounded',
                                    link.active
                                        ? 'bg-blue-600 text-white border-blue-600'
                                        : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50',
                                    !link.url && 'opacity-50 cursor-not-allowed'
                                ]" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </DashboardLayout>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({
    dokumentasis: Object,
    filters: Object, userRole: { type: String, required: true },
});
const canCreate = computed(() => true); // Semua role bisa create & read

const canUpdate = computed(() => {
    const roles = ['HRD Training Batam', 'HRD Manajer Jakarta', 'HRD Asisten Manajer Jakarta', 'HRD Personalia Batam', 'HRD Payroll Batam'];
    return roles.includes(props.userRole);
});

const canDelete = computed(() => {
    const roles = ['HRD Training Batam', 'HRD Manajer Jakarta', 'HRD Personalia Batam'];
    return roles.includes(props.userRole);
});
const form = useForm({
    file: null,
    tipe_konten: '',
});

const filters = ref({
    search: props.filters?.search || '',
    per_page: props.filters?.per_page || 10
});

const selectedFile = ref(null);
const isDragging = ref(false);
const fileInput = ref(null);

const handleFileSelect = (event) => {
    const file = event.target.files[0];
    if (file) {
        // Determine if it's a photo or video based on file type
        const isPhoto = file.type.startsWith('image/');
        const isVideo = file.type.startsWith('video/');

        if (isPhoto && file.size > 5 * 1024 * 1024) {
            alert('Ukuran file foto tidak boleh lebih dari 5 MB');
            return;
        }
        if (isVideo && file.size > 50 * 1024 * 1024) {
            alert('Ukuran file video tidak boleh lebih dari 50 MB');
            return;
        }
        if (!isPhoto && !isVideo) {
            alert('File harus berformat Foto (JPG, PNG, GIF) atau Video (MP4, MPEG)');
            return;
        }

        // Auto-set tipe_konten based on file type
        form.tipe_konten = isPhoto ? 'foto' : 'video';
        selectedFile.value = file;
        form.file = file;
    }
};

const handleDrop = (event) => {
    isDragging.value = false;
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        fileInput.value.files = files;
        handleFileSelect({ target: { files } });
    }
};

const submitForm = () => {
    if (!selectedFile.value) {
        alert('Pilih file terlebih dahulu');
        return;
    }
    if (!form.tipe_konten) {
        alert('Pilih tipe konten terlebih dahulu');
        return;
    }

    const formData = new FormData();
    formData.append('file', selectedFile.value);
    formData.append('tipe_konten', form.tipe_konten);

    form.post(route('upload-dokumentasi.store'), {
        onSuccess: () => {
            selectedFile.value = null;
            form.tipe_konten = '';
            fileInput.value.value = '';
        },
    });
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const downloadFile = (dokumentasi) => {
    window.location.href = route('upload-dokumentasi.download', dokumentasi.id);
};

const deleteFile = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus file ini?')) {
        const tempForm = useForm({});
        tempForm.delete(route('upload-dokumentasi.destroy', id));
    }
};

const applyFilters = () => {
    const params = new URLSearchParams();
    if (filters.value.search) {
        params.append('search', filters.value.search);
    }
    params.append('per_page', filters.value.per_page);

    window.location.href = route('upload-dokumentasi.index') + (params.toString() ? '?' + params.toString() : '');
};
</script>
