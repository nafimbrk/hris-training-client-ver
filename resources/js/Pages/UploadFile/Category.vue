<template>

    <Head :title="categoryName" />

    <DashboardLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ categoryName }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Back Button -->
                <div class="mb-4">
                    <Link :href="route('upload-file.index')" class="text-indigo-600 hover:underline">
                        ← Kembali ke Upload File
                    </Link>
                </div>

                <!-- Search & Filter -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row md:justify-end gap-4">
                            <input v-model="search" @input="debouncedSearch" type="text"
                                placeholder="Cari nama atau NIP..."
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" />
                            <select v-model="type" @change="handleTypeChange"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Semua Jenis</option>
                                <option value="PJH">PJH</option>
                                <option value="PBM">PBM</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        NIP</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Seksi</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Departemen</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jenis</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="k in karyawanData.data" :key="k.id">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ k.nik }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ k.nama_karyawan }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ k.seksi }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ k.department }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span
                                            :class="k.lok === 'PJH' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'"
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                            {{ k.lok }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <Link
                                            :href="route('upload-file.show', { category: category, karyawanId: k.id })"
                                            class="text-indigo-600 hover:text-indigo-900">
                                            Upload File
                                        </Link>
                                    </td>
                                </tr>
                                <tr v-if="karyawanData.data && karyawanData.data.length === 0">
                                    <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                        {{ loading ? 'Loading...' : 'Tidak ada data karyawan' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
<div v-if="karyawanData.last_page > 1" class="px-6 py-4 bg-white border-t border-gray-200">
    <div class="flex items-center justify-between">
        <!-- Info -->
        <div class="text-sm text-gray-600">
            Halaman {{ karyawanData.current_page }} dari {{ karyawanData.last_page }}
        </div>

        <!-- Pagination Buttons -->
        <div class="flex gap-1">
            <!-- Previous -->
            <button @click="changePage(karyawanData.current_page - 1)"
                :disabled="karyawanData.current_page === 1"
                class="px-3 py-1 border border-gray-300 rounded text-sm bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition">
                ← Prev
            </button>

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
                <button 
                    v-else
                    @click="changePage(parseInt(link.label))"
                    :class="{
                        'bg-blue-600 text-white border-blue-600': link.active,
                        'bg-white text-gray-700 border-gray-300 hover:bg-gray-50': !link.active
                    }" 
                    class="px-3 py-1 border rounded text-sm transition font-medium"
                >
                    {{ link.label }}
                </button>
            </template>

            <!-- Next -->
            <button @click="changePage(karyawanData.current_page + 1)"
                :disabled="karyawanData.current_page === karyawanData.last_page"
                class="px-3 py-1 border border-gray-300 rounded text-sm bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition">
                Next →
            </button>
        </div>
    </div>
</div>

                </div>
            </div>
        </div>
    </DashboardLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({
    category: String,
    categoryName: String
});



const search = ref('');
const type = ref('');
const karyawanData = ref({ data: [] });
const loading = ref(false);
const currentPage = ref(1);  // ← Tambah state untuk page
let searchTimeout = null;

// ✅ visibleLinks - PERSIS seperti Training Program (dengan ellipsis)
const visibleLinks = computed(() => {
    const links = [];
    const total = karyawanData.value.last_page || 1;
    const current = karyawanData.value.current_page || 1;
    
    if (total <= 0) return links;
    
    // Helper: buat object link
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


// ← Tambah fungsi untuk ganti halaman
const changePage = (page) => {
    if (page < 1 || page > karyawanData.value.last_page) return;

    currentPage.value = page;
    searchKaryawan();  // Fetch data dengan page baru
};


const searchKaryawan = () => {
    loading.value = true;

    // ✅ PAKAI AXIOS UNTUK API CALL
    axios.get(route('upload-file.search', props.category), {
        params: {
            search: search.value,
            type: type.value,
            page: currentPage.value  // ← Kirim parameter page
        }
    })
        .then(response => {
            // ✅ Response dari axios: response.data
            karyawanData.value = response.data;
            loading.value = false;
        })
        .catch(error => {
            console.error('Error fetching karyawan:', error);
            loading.value = false;
        });
};

// Debounce search (tunggu 300ms setelah user berhenti ketik)
const debouncedSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        currentPage.value = 1;
        searchKaryawan();
    }, 300);
};

const handleTypeChange = () => {
    currentPage.value = 1;
    searchKaryawan();
};

// Load data saat component pertama kali mount
onMounted(() => {
    searchKaryawan();
});
</script>