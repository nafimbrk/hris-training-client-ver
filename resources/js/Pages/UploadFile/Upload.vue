<script setup>
import { ref, watch, computed } from 'vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({
    karyawan: Object,
    category: String,
    categoryName: String,
    existingFiles: Object,
    // existingCount: Number,
    filters: Object  // ← Dari controller
});

// ===== PAGINATION: Manual Range Generator dengan Ellipsis =====
const paginationRange = computed(() => {
    const currentPage = props.existingFiles.current_page || 1;
    const lastPage = props.existingFiles.last_page || 1;
    const delta = 1; // Jumlah halaman sebelum & sesudah current page
    
    const range = [];
    
    // Selalu tampilkan halaman 1
    range.push(1);
    
    // Hitung range sekitar current page
    const start = Math.max(2, currentPage - delta);
    const end = Math.min(lastPage - 1, currentPage + delta);
    
    // Tambahkan ellipsis setelah halaman 1 jika perlu
    if (start > 2) {
        range.push('...');
    }
    
    // Tambahkan halaman di sekitar current
    for (let i = start; i <= end; i++) {
        if (!range.includes(i)) {
            range.push(i);
        }
    }
    
    // Tambahkan ellipsis sebelum last page jika perlu
    if (end < lastPage - 1) {
        range.push('...');
    }
    
    // Selalu tampilkan last page (jika berbeda dengan 1)
    if (lastPage > 1 && !range.includes(lastPage)) {
        range.push(lastPage);
    }
    
    return range;
});

// Helper untuk build URL dengan page parameter (preserve filters)
const buildPageUrl = (page) => {
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    
    // Preserve query params: search & per_page
    if (search.value) url.searchParams.set('search', search.value);
    if (perPage.value) url.searchParams.set('per_page', perPage.value);
    
    return url.pathname + url.search;
};
// ===== END PAGINATION =====

const selectedFiles = ref([]);
const isDragging = ref(false);
const fileInput = ref(null);
const form = useForm({ files: [] });

// ✅ Init filters dari props
const search = ref(props.filters?.search || '');
const perPage = ref(props.filters?.per_page || 10);

let searchTimeout = null;

// ✅ Watch search: debounce 300ms
watch(search, () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        applyFilters();
    }, 300);
});

// ✅ Watch perPage: langsung submit
watch(perPage, () => {
    applyFilters();
});

// ✅ Satu-satunya fungsi applyFilters
const applyFilters = () => {
    router.get(
        route('upload-file.show', {
            category: props.category,
            karyawanId: props.karyawan.id
        }),
        {
            search: search.value,
            per_page: perPage.value
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true
        }
    );
};

// ✅ File handlers
const handleFileSelect = (e) => {
    const files = Array.from(e.target.files);
    addFiles(files);
};

const handleDrop = (e) => {
    isDragging.value = false;
    const files = Array.from(e.dataTransfer.files);
    addFiles(files);
};

const addFiles = (files) => {
    // const remaining = 10 - props.existingCount;

    // if (files.length > remaining) {
    //     form.setError('files', `Maksimal ${remaining} file lagi`);
    //     return;
    // }

    const invalidFiles = files.filter(f => f.size > 5 * 1024 * 1024);
    if (invalidFiles.length > 0) {
        form.setError('files', `File ${invalidFiles[0].name} melebihi 5MB`);
        return;
    }

    selectedFiles.value = [...selectedFiles.value, ...files];
    form.files = selectedFiles.value;
    form.clearErrors('files');
};

const removeFile = (index) => {
    selectedFiles.value.splice(index, 1);
    form.files = selectedFiles.value;
};

const formatFileSize = (bytes) => {
    if (!bytes) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
};

// ✅ Submit upload
const submit = () => {
    if (selectedFiles.value.length === 0) return;

    form.post(route('upload-file.upload', {
        category: props.category,
        karyawanId: props.karyawan.id
    }), {
        onSuccess: () => {
            selectedFiles.value = [];
            form.reset();
            if (fileInput.value) fileInput.value.value = '';
            applyFilters(); // Reload dengan filters tetap aktif
        }
    });
};

// ✅ Delete file
const deleteFile = (id) => {
    if (!confirm('Yakin ingin menghapus file ini?')) return;

    router.delete(route('upload-file.destroy', id), {
        onSuccess: () => applyFilters()
    });
};


</script>





<template>
    <DashboardLayout>
        <div class="p-6">
            <div class="mb-6">
                <Link :href="route('upload-file.category', category)" class="text-indigo-600 hover:underline">
                    ← Kembali
                </Link>
                <h1 class="text-2xl font-bold mt-4">{{ categoryName }}</h1>
            </div>

            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-lg font-semibold mb-4">Info Karyawan</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div><label class="text-sm text-gray-500">NIP</label>
                        <p class="font-medium">{{ karyawan.nik }}</p>
                    </div>
                    <div><label class="text-sm text-gray-500">Nama</label>
                        <p class="font-medium">{{ karyawan.nama_karyawan }}</p>
                    </div>
                    <div><label class="text-sm text-gray-500">Seksi</label>
                        <p class="font-medium">{{ karyawan.seksi }}</p>
                    </div>
                    <div><label class="text-sm text-gray-500">Departemen</label>
                        <p class="font-medium">{{ karyawan.department }}</p>
                    </div>
                    <div><label class="text-sm text-gray-500">Jabatan</label>
                        <p class="font-medium">{{ karyawan.jabatan }}</p>
                    </div>
                    <div><label class="text-sm text-gray-500">Jenis</label>
                        <p class="font-medium">{{ karyawan.lok }}</p>
                    </div>
                </div>
            </div>

            <!-- Upload Form -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-lg font-semibold mb-4">Upload File</h2>

                <!-- <div class="mb-4">
                    <p class="text-sm text-gray-600">
                        File sudah ada: {{ existingCount }} / 10
                        <span v-if="existingCount >= 10" class="text-red-600 font-bold"> (Maksimal tercapai)</span>
                    </p>
                </div> -->

                <!-- Drag & Drop Area -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-12 text-center hover:border-blue-400 transition cursor-pointer bg-gray-50"
                    :class="{ 'border-blue-400 bg-blue-50': isDragging }" @click="$refs.fileInput.click()"
                    @dragover.prevent="isDragging = true" @dragleave.prevent="isDragging = false"
                    @drop.prevent="handleDrop">
                    <p class="text-gray-700 text-center mb-2">
                        <span class="font-semibold">Silahkan pilih file PDF / DOC / Excel / Image</span>
                    </p>
                    <p class="text-sm text-gray-500">
                        *Max: 5MB per file
                    </p>

                    <input ref="fileInput" type="file" multiple @change="handleFileSelect"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" class="hidden" />
                </div>

                <!-- Pilih File Button -->
                <div class="flex justify-center mt-6">
                    <button type="button" @click="$refs.fileInput.click()"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                        Pilih File
                    </button>
                </div>

                <!-- Selected Files Preview -->
                <div class="mt-6">
                    <h3 class="font-semibold mb-3">File yang dipilih:</h3>
                    <div class="space-y-2">
                        <div v-for="(file, index) in selectedFiles" :key="index"
                            class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-lg p-3">
                            <div>
                                <p class="text-sm font-medium">{{ file.name }}</p>
                                <p class="text-xs text-gray-500">{{ formatFileSize(file.size) }}</p>
                            </div>
                            <button @click="removeFile(index)" class="text-red-600 hover:text-red-800 text-sm">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Error Message -->
                <p v-if="form.errors.files" class="mt-4 text-red-600 text-sm">
                    {{ form.errors.files }}
                </p>

                <!-- Submit Button -->
                <div class="flex justify-center mt-6">
                    <button type="button" @click="submit" :disabled="form.processing || selectedFiles.length === 0"
                        class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 disabled:opacity-50 transition">
                        {{ form.processing ? 'Uploading...' : 'Upload' }}
                    </button>
                </div>

                <!-- Search & Filters -->
                <div class="mt-8 pt-6 border-t">
                    <div class="flex gap-4 mb-6">
                        <input v-model="search" type="text" placeholder="Cari nama file..."
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" />
                        <select v-model="perPage"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>

                    <!-- Files Table -->
                    <div v-if="existingFiles && existingFiles.data && existingFiles.data.length > 0">
                        <div class="space-y-2">
                            <div v-for="file in existingFiles.data" :key="file.id"
                                class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-lg p-3">
                                <div>
                                    <p class="text-sm font-medium">{{ file.nama_file }}</p>
                                    <p class="text-xs text-gray-500">{{ formatFileSize(file.file_size * 1024) }}</p>
                                </div>
                                <div class="space-x-2">
                                    <a :href="route('upload-file.download', file.id)"
                                        class="text-blue-600 hover:underline text-sm">Download</a>
                                    <button @click="deleteFile(file.id)"
                                        class="text-red-600 hover:underline text-sm">Hapus</button>
                                </div>
                            </div>
                        </div>

                        <!-- Pagination -->
<div v-if="existingFiles.last_page > 1" class="mt-6 flex items-center justify-between">
    <div class="text-sm text-gray-600">
        Menampilkan {{ existingFiles.from }} hingga {{ existingFiles.to }} dari {{ existingFiles.total }} file
    </div>
    
    <!-- Pagination Links dengan Ellipsis -->
    <div class="flex gap-1">
        <!-- Previous Button -->
        <button 
            v-if="existingFiles.prev_page_url"
            @click.prevent="router.visit(buildPageUrl(existingFiles.current_page - 1), { preserveState: true, preserveScroll: true })"
            class="px-3 py-1 border border-gray-300 rounded text-sm bg-white text-gray-700 hover:bg-gray-50"
        >
            ← Prev
        </button>
        <span v-else class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
            ← Prev
        </span>

        <!-- Page Numbers dari paginationRange -->
        <template v-for="(page, index) in paginationRange" :key="index">
            <!-- Ellipsis (...) -->
            <span 
                v-if="page === '...'" 
                class="px-3 py-1 text-sm text-gray-500 select-none"
            >
                ...
            </span>
            
            <!-- Page Button -->
            <button 
                v-else
                @click.prevent="router.visit(buildPageUrl(page), { preserveState: true, preserveScroll: true })"
                :class="[
                    'px-3 py-1 border text-sm rounded',
                    page === existingFiles.current_page 
                        ? 'bg-blue-600 text-white border-blue-600' 
                        : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'
                ]"
            >
                {{ page }}
            </button>
        </template>

        <!-- Next Button -->
        <button 
            v-if="existingFiles.next_page_url"
            @click.prevent="router.visit(buildPageUrl(existingFiles.current_page + 1), { preserveState: true, preserveScroll: true })"
            class="px-3 py-1 border border-gray-300 rounded text-sm bg-white text-gray-700 hover:bg-gray-50"
        >
            Next →
        </button>
        <span v-else class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
            Next →
        </span>
    </div>
</div>
                    </div>

                    <!-- No Data Message -->
                    <div v-else class="text-center py-12 bg-gray-50 rounded-lg border border-gray-200">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <p class="mt-4 text-gray-600">
                            {{ search ? 'Tidak ada file yang cocok dengan pencarian' : 'Belum ada file yang diupload' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
