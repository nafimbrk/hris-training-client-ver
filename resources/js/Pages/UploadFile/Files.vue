<template>
    <Head :title="`Daftar File - ${categoryName}`" />
    
    <DashboardLayout>
        

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Back Button -->
                <div class="mb-4">
                    <Link :href="route('upload-file.index')" class="text-indigo-600 hover:underline">
                        ← Kembali ke Upload File
                    </Link>
                </div>

                <!-- Search & Per Page -->
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
    <div class="p-6">
        <div class="flex gap-4">
            <!-- Search Input (auto with debounce) -->
            <input 
                v-model="search" 
                @input="debouncedSearch"
                type="text" 
                placeholder="Cari nama file atau nama karyawan..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
            />
            <!-- Per Page Dropdown (auto submit) -->
            <select 
                v-model="perPage" 
                @change="applyPerPage"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
            >
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
    </div>
</div>

                <!-- Files Table -->
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama File</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori Training</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ukuran</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe File</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diupload Oleh</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Upload</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="(file, index) in files.data" :key="file.id" class="hover:bg-gray-50">
                    <!-- No -->
                    <td class="px-4 py-3 text-sm text-gray-900">
                        {{ (files.current_page - 1) * files.per_page + index + 1 }}
                    </td>
                    
                    <!-- Nama File -->
                    <td class="px-4 py-3 text-sm text-gray-900 font-medium">
                        {{ file.nama_file }}
                    </td>
                    
                    <!-- Tipe Konten -->
                    <td class="px-4 py-3 text-sm">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ getCategoryName(file.category) }}
                        </span>
                    </td>
                    
                    <!-- Ukuran -->
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ formatFileSize(file.file_size) }}
                    </td>
                    
                    <!-- Tipe File -->
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ getFileExtension(file.file_type) }}
                    </td>
                    
                    <!-- Diupload Oleh -->
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ file.karyawan.nama_karyawan }}
                    </td>
                    
                    <!-- Tanggal Upload -->
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ formatDate(file.created_at) }}
                    </td>
                    
                    <!-- Aksi -->
                    <td class="px-4 py-3 text-sm">
                        <div class="flex gap-2">
                            <a :href="route('upload-file.download', file.id)"
                               class="text-blue-600 hover:text-blue-900 font-medium text-xs">
                                Download
                            </a>
                            <button @click="deleteFile(file.id)"
                                    class="text-red-600 hover:text-red-900 font-medium text-xs">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                <tr v-if="files.data.length === 0">
                    <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">
                        Tidak ada file dalam kategori ini
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
<!-- Pagination -->
<!-- Pagination -->
<div v-if="files.last_page > 1" class="px-4 py-3 border-t border-gray-200 bg-gray-50">
    <div class="flex items-center justify-between">
        <!-- Showing Info -->
        <div class="text-sm text-gray-600">
            Menampilkan {{ files.from }} hingga {{ files.to }} dari {{ files.total }} data
        </div>
        
        <!-- Pagination Controls -->
        <div class="flex gap-1">
            <!-- Previous Button -->
            <Link 
                v-if="files.prev_page_url"
                :href="files.prev_page_url"
                @click.prevent="changePage(files.prev_page_url)"
                class="px-3 py-1 border border-gray-300 rounded text-sm bg-white text-gray-700 hover:bg-gray-50"
            >
                ← Previous
            </Link>
            <span v-else class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
                ← Previous
            </span>

            <!-- Page Numbers dari visibleLinks -->
            <template v-for="(link, index) in visibleLinks" :key="index">
                <!-- Ellipsis (...) -->
                <span 
                    v-if="link.label === '...'" 
                    class="px-3 py-1 text-sm text-gray-500 select-none"
                >
                    ...
                </span>
                
                <!-- Page Button -->
                <Link 
                    v-else
                    :href="buildPageUrl(parseInt(link.label))"
                    @click.prevent="changePage(buildPageUrl(parseInt(link.label)))"
                    :class="[
                        'px-3 py-1 border text-sm rounded',
                        link.active 
                            ? 'bg-blue-600 text-white border-blue-600' 
                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'
                    ]"
                >
                    {{ link.label }}
                </Link>
            </template>

            <!-- Next Button -->
            <Link 
                v-if="files.next_page_url"
                :href="files.next_page_url"
                @click.prevent="changePage(files.next_page_url)"
                class="px-3 py-1 border border-gray-300 rounded text-sm bg-white text-gray-700 hover:bg-gray-50"
            >
                Next →
            </Link>
            <span v-else class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
                Next →
            </span>
        </div>
    </div>
</div>
</div>

                
            </div>
        </div>
    </DashboardLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({ 
    category: String, 
    categoryName: String,
    files: Object 
});

// ✅ visibleLinks - BUAT MANUAL (tidak tergantung Laravel links)
const visibleLinks = computed(() => {
    const total = props.files.last_page || 1;
    const current = props.files.current_page || 1;
    const links = [];
    
    if (total <= 0) return links;
    
    // Helper untuk membuat link object
    const makeLink = (label, active = false) => ({
        label: label.toString(),
        active: active
    });
    
    // 1. Selalu tampilkan halaman 1
    links.push(makeLink('1', current === 1));
    
    // 2. Ellipsis setelah halaman 1 jika perlu
    if (current > 3 && total > 5) {
        links.push(makeLink('...', false));
    }
    
    // 3. Tampilkan halaman di sekitar current (current-1, current, current+1)
    const start = Math.max(2, current - 1);
    const end = Math.min(total - 1, current + 1);
    
    for (let i = start; i <= end; i++) {
        links.push(makeLink(i, current === i));
    }
    
    // 4. Ellipsis sebelum halaman terakhir jika perlu
    if (current < total - 2 && total > 5) {
        links.push(makeLink('...', false));
    }
    
    // 5. Selalu tampilkan halaman terakhir jika total > 1
    if (total > 1) {
        links.push(makeLink(total, current === total));
    }
    
    return links;
});

const search = ref('');
let searchTimeout = null;
const perPage = ref(props.files?.per_page || 10); // ← Tambah ini


const debouncedSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(route('upload-file.files', props.category), 
            { 
                search: search.value,
                per_page: perPage.value  // ← Kirim per_page juga
            },
            { preserveState: true }
        );
    }, 300);
};

// ← Tambah fungsi ini: Auto submit saat per_page berubah
const applyPerPage = () => {
    router.get(route('upload-file.files', props.category), 
        { 
            search: search.value,
            per_page: perPage.value 
        },
        { preserveState: true }
    );
};

// ← Tambah fungsi ini: Handle klik pagination
const changePage = (url) => {
    router.visit(url, { preserveState: true });
};

const deleteFile = (id) => {
    if (!confirm('Yakin ingin menghapus file ini?')) return;
    
    router.delete(route('upload-file.destroy', id), {
        onSuccess: () => router.reload()
    });
};

// Helper: Format nama kategori
const getCategoryName = (category) => {
    const categories = {
        'training_program': 'Training Program',
        'training_evaluation': 'Training Evaluation',
        'training_attendance': 'Training Attendance',
        'training_record': 'Training Record',
        'training_instruction': 'Training Instruction',
    };
    return categories[category] || category;
};

// Helper: Format ukuran file
const formatFileSize = (sizeInKB) => {
    if (!sizeInKB) return '0 KB';
    const size = parseFloat(sizeInKB);
    
    if (size >= 1024) {
        return (size / 1024).toFixed(2) + ' MB';
    }
    return size.toFixed(2) + ' KB';
};

// Helper: Ambil ekstensi file dari mime type
const getFileExtension = (mimeType) => {
    if (!mimeType) return '-';
    
    const mimeToExt = {
        'application/pdf': 'PDF',
        'application/msword': 'DOC',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document': 'DOCX',
        'application/vnd.ms-excel': 'XLS',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet': 'XLSX',
        'image/jpeg': 'JPEG',
        'image/jpg': 'JPG',
        'image/png': 'PNG',
        'image/gif': 'GIF',
    };
    
    return mimeToExt[mimeType] || mimeType.split('/')[1]?.toUpperCase() || 'FILE';
};

// ✅ BENAR - Hanya 1 fungsi
const formatDate = (dateString) => {
    if (!dateString) return '-';
    
    const date = new Date(dateString);
    const options = { 
        day: '2-digit', 
        month: 'short', 
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    
    return date.toLocaleDateString('id-ID', options);
};

// Build URL untuk pagination
const buildPageUrl = (page) => {
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    return url.toString();
};
</script>

<style scoped>
/* Badge styling untuk tipe konten */
.bg-blue-100 {
    background-color: #dbeafe;
}

.text-blue-800 {
    color: #1e40af;
}

/* Hover effect untuk table row */
.hover:bg-gray-50:hover {
    background-color: #f9fafb;
}
</style>