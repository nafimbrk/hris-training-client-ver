<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    records: Object,
    filters: Object,
    departments: Array,
    userRole: String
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
const showModal = ref(false);
const showDetailModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const detailData = ref(null);
const detailCurrentPage = ref(1);
const detailPerPage = 10;

// Autocomplete variables
const showKaryawanDropdown = ref(false);
const karyawanSearchResults = ref([]);
const karyawanInputRef = ref(null);

const form = useForm({
    kelompok: 'PT. Pipa Mas Putih',
    nama_karyawan: '',
    id_no: '',
    position: '',
    department: '',
    training_details: [],
});

const searchForm = useForm({
    search: props.filters.search || '',
    department: props.filters.department || '',
    per_page: props.records.per_page || 10,
    branch: props.filters?.branch || '',
});

// ✅ Tambahkan ini di TrainingRecord.vue (setelah searchForm)
const visibleLinks = computed(() => {
    const links = props.records.links || [];
    const lastPage = props.records.last_page || 1;

    return links.filter(link => {
        // Tampilkan ellipsis
        if (link.label === '...') {
            return true;
        }

        const pageNum = parseInt(link.label);

        // Tampilkan halaman pertama
        if (pageNum === 1) {
            return true;
        }

        // Tampilkan 2 halaman terakhir
        if (pageNum >= lastPage - 1 && pageNum <= lastPage) {
            return true;
        }

        // Tampilkan halaman aktif jika belum termasuk
        if (link.active) {
            return true;
        }

        return false;
    });
});
// Form fields for adding training details
const trainingDetailForm = ref({
    no_training: '',
    tanggal: '',
    description: '',
    instructure: '',
    remarks: 'Internal',
});

const openModal = () => {
    isEditing.value = false;
    form.reset();

    // SET OTOMATIS KELOMPOK
    form.kelompok = 'PT. Pipa Mas Putih';

    trainingDetailForm.value = {
        no_training: '',
        tanggal: '',
        description: '',
        instructure: '',
        remarks: 'Internal',
    };

    showModal.value = true;
};

const openEditModal = (item) => {
    isEditing.value = true;
    editingId.value = item.id;
    form.kelompok = item.kelompok;
    form.nama_karyawan = item.nama_karyawan;
    form.id_no = item.id_no;
    form.position = item.position;
    form.department = item.department;
    form.training_details = item.training_details || [];
    trainingDetailForm.value = {
        no_training: '',
        tanggal: '',
        description: '',
        instructure: '',
        remarks: 'Internal',
    };
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
    trainingDetailForm.value = {
        no_training: '',
        tanggal: '',
        description: '',
        instructure: '',
        remarks: 'Internal',
    };
};

const openDetailModal = (item) => {
    detailData.value = item;
    detailCurrentPage.value = 1;
    showDetailModal.value = true;
};



const closeDetailModal = () => {
    showDetailModal.value = false;
    detailData.value = null;
    detailCurrentPage.value = 1;
};

const paginatedTrainingDetails = computed(() => {
    if (!detailData.value || !detailData.value.training_details) return [];

    // Clone array supaya tidak merubah data asli
    let sorted = [...detailData.value.training_details];

    // Urutkan berdasarkan tanggal (terlama ke terbaru)
    sorted.sort((a, b) => new Date(a.tanggal) - new Date(b.tanggal));

    const start = (detailCurrentPage.value - 1) * detailPerPage;
    const end = start + detailPerPage;

    return sorted.slice(start, end);
});

const totalDetailPages = computed(() => {
    if (!detailData.value || !detailData.value.training_details) return 0;
    return Math.ceil(detailData.value.training_details.length / detailPerPage);
});

const visibleDetailPages = computed(() => {
    const total = totalDetailPages.value;
    const current = detailCurrentPage.value;
    const delta = 1; // Menampilkan 1 halaman sebelum & sesudah halaman aktif

    const pages = [];
    const start = Math.max(1, current - delta);
    const end = Math.min(total, current + delta);

    // Tampilkan halaman 1 + ellipsis jika perlu
    if (start > 1) {
        pages.push(1);
        if (start > 2) pages.push('...');
    }

    // Tampilkan halaman di sekitar current
    for (let i = start; i <= end; i++) {
        pages.push(i);
    }

    // Tampilkan ellipsis + halaman terakhir jika perlu
    if (end < total) {
        if (end < total - 1) pages.push('...');
        pages.push(total);
    }

    return pages;
});

const goToDetailPage = (page) => {
    detailCurrentPage.value = page;
};

const prevDetailPage = () => {
    if (detailCurrentPage.value > 1) {
        detailCurrentPage.value--;
    }
};

const nextDetailPage = () => {
    if (detailCurrentPage.value < totalDetailPages.value) {
        detailCurrentPage.value++;
    }
};



// Search karyawan function
// Search karyawan function
const searchKaryawan = async (query) => {
    // ❌ HAPUS pengecekan ini (karena controller tidak memblokir query pendek)
    // if (query.length < 2) {
    //     karyawanSearchResults.value = [];
    //     showKaryawanDropdown.value = false;
    //     return;
    // }

    try {
        const response = await axios.get(route('training-record.search-karyawan'), {
            params: {
                q: query,
                // ✅ TAMBAHKAN INI: Kirim department saat ini agar hasil search terfilter
                department: form.department || null
            }
        });
        karyawanSearchResults.value = response.data;
        showKaryawanDropdown.value = response.data.length > 0;
    } catch (error) {
        console.error('Error searching karyawan:', error);
        karyawanSearchResults.value = [];
        showKaryawanDropdown.value = false;
    }
};

// Select karyawan from dropdown
const selectKaryawan = (karyawan) => {
    form.nama_karyawan = karyawan.nama_karyawan;
    form.id_no = karyawan.nik;
    form.position = karyawan.jabatan;
    form.department = karyawan.department;
    showKaryawanDropdown.value = false;
    karyawanSearchResults.value = [];
};

// Close dropdown when clicking outside
const closeKaryawanDropdown = () => {
    setTimeout(() => {
        showKaryawanDropdown.value = false;
    }, 200);
};

const addTrainingDetail = () => {
    if (trainingDetailForm.value.no_training && trainingDetailForm.value.tanggal && trainingDetailForm.value.description && trainingDetailForm.value.instructure) {
        form.training_details.push({ ...trainingDetailForm.value });
        trainingDetailForm.value = {
            no_training: '',
            tanggal: '',
            description: '',
            instructure: '',
            remarks: 'Internal',
        };
    }
};

const removeTrainingDetail = (index) => {
    form.training_details.splice(index, 1);
};

const submit = () => {
    if (isEditing.value) {
        form.post(route('training-record.update', editingId.value), {
            onSuccess: () => closeModal()
        });
    } else {
        form.post(route('training-record.store'), {
            onSuccess: () => closeModal()
        });
    }
};

const deleteRecord = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        form.delete(route('training-record.destroy', id));
    }
};

const handleSearch = () => {
    searchForm.get(route('training-record.index'), {
        preserveState: true,
        preserveScroll: true
    });
};


const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
};

const getTrainingDetailDisplay = (detail) => {
    return `${detail.no_training} - ${detail.description} - ${formatDate(detail.tanggal)} - ${detail.instructure} - ${detail.remarks}`;
};

const exportPDF = () => {
    const params = new URLSearchParams();
    if (searchForm.search) params.append('search', searchForm.search);
    const queryString = params.toString();
    window.open(route('training-record.export-pdf') + (queryString ? '?' + queryString : ''), '_blank');
};

const exportExcel = () => {
    const params = new URLSearchParams();
    if (searchForm.search) params.append('search', searchForm.search);
    const queryString = params.toString();
    window.open(route('training-record.export-excel') + (queryString ? '?' + queryString : ''), '_blank');
};

const exportPDFById = (id) => {
    window.open(route('training-record.export-pdf-id', id), '_blank');
};

const exportExcelById = (id) => {
    window.open(route('training-record.export-excel-id', id), '_blank');
};

// Tambahkan di dalam <script setup>

// State untuk inline edit
const editingDetailIndex = ref(null);
const editingDetailForm = ref({});

// Open edit mode for a detail
const openEditDetail = (detail, index) => {
    editingDetailIndex.value = index;
    editingDetailForm.value = { ...detail }; // Clone to avoid direct mutation
};

// Cancel edit
const cancelEditDetail = () => {
    editingDetailIndex.value = null;
    editingDetailForm.value = {};
};

// Save edit via backend
const saveEditDetail = (index) => {
    if (!detailData.value) return;

    // Use Inertia visit with POST method
    router.post(
        route('training-record.detail.update', {
            recordId: detailData.value.id,
            detailIndex: index
        }),
        {
            no_training: editingDetailForm.value.no_training,
            tanggal: editingDetailForm.value.tanggal,
            description: editingDetailForm.value.description,
            instructure: editingDetailForm.value.instructure,
            remarks: editingDetailForm.value.remarks,
        },
        {
            onSuccess: () => {
                // Refresh detailData with updated record from backend
                // Option 1: Reload page (simple)
                // router.reload({ only: ['records'] });

                // Option 2: Update local state (better UX)
                if (detailData.value.training_details) {
                    detailData.value.training_details[index] = { ...editingDetailForm.value };
                }

                cancelEditDetail();
            },
            onError: (errors) => {
                console.error('Update failed:', errors);
            }
        }
    );
};

// Delete detail via backend
const deleteDetail = (index) => {
    if (!detailData.value) return;

    if (!confirm('Yakin ingin menghapus training detail ini?')) return;

    router.delete(
        route('training-record.detail.delete', {
            recordId: detailData.value.id,
            detailIndex: index
        }),
        {
            onSuccess: () => {
                // Update local state: remove the item
                if (detailData.value.training_details) {
                    detailData.value.training_details.splice(index, 1);
                    // Re-calculate pagination if needed
                    if (detailCurrentPage.value > totalDetailPages.value && totalDetailPages.value > 0) {
                        detailCurrentPage.value = totalDetailPages.value;
                    }
                }
            },
            onError: (errors) => {
                console.error('Delete failed:', errors);
            }
        }
    );
};



</script>

<template>

    <Head title="Training Records" />

    <DashboardLayout>
        <div class="bg-white">
            <!-- Header -->
            <div class="flex justify-between items-center p-8 border-b-2 border-gray-900">
                <h2 class="text-3xl font-bold text-gray-900">Training Records</h2>
            </div>

            <!-- Filters and Controls -->
            <div class="p-6 bg-gray-50 border-b border-gray-200">
                <div class="flex flex-wrap gap-4 items-end">
                    <!-- Show entries -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-700">Show</label>
                        <select v-model="searchForm.per_page" @change="handleSearch"
                            class="border border-gray-300 rounded px-3 py-2 text-sm">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>

                    <!-- ✅ Branch Filter (PJH/PBM) - BARU -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-700">Location</label>
                        <select v-model="searchForm.branch" @change="handleSearch"
                            class="border border-gray-300 rounded px-3 py-2 text-sm">
                            <option value="">All</option>
                            <option value="PJH">PJH</option>
                            <option value="PBM">PBM</option>
                        </select>
                    </div>

                    <!-- Filter Department -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-700">Department</label>
                        <select v-model="searchForm.department" @change="handleSearch"
                            class="border border-gray-300 rounded px-3 py-2 text-sm">
                            <option value="">All</option>
                            <option v-for="dept in departments" :key="dept" :value="dept">
                                {{ dept }}
                            </option>
                        </select>
                    </div>

                    <!-- Search -->
                    <div class="flex items-center gap-2 flex-1">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input v-model="searchForm.search" @keyup.enter="handleSearch" type="text"
                            placeholder="Search Nama Karyawan"
                            class="flex-1 border border-gray-300 rounded px-3 py-2 text-sm" />
                    </div>

                    <!-- Buttons -->
                    <button @click="openModal"
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm font-medium transition">
                        + Add Record
                    </button>
                </div>


            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Kelompok</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Nama Karyawan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                ID NO</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Position</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Department</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Location</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Jml Training</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="(item, index) in records.data" :key="item.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">{{ (records.current_page - 1) * records.per_page
                                + index + 1 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.kelompok }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.nama_karyawan }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.id_no }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.position }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.department }}</td>
                            <!-- Opsi 1: Optional chaining + fallback -->
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ item.karyawan?.lok ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ (item.training_details || []).length }}</td>
                            <td class="px-6 py-4 text-sm space-x-1 flex">
                                <button v-if="canUpdate" @click="openEditModal(item)"
                                    class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-black rounded text-xs font-medium transition">
                                    Edit
                                </button>
                                <button v-if="canDelete" @click="deleteRecord(item.id)"
                                    class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs font-medium transition">
                                    Delete
                                </button>
                                <button @click="openDetailModal(item)"
                                    class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs font-medium transition">
                                    Detail
                                </button>
                                <button @click="exportPDFById(item.id)"
                                    class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded text-xs font-medium transition flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    PDF
                                </button>
                                <button @click="exportExcelById(item.id)"
                                    class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-xs font-medium transition flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z" />
                                    </svg>
                                    Excel
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-white px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    {{ records.from }} - {{ records.to }} of {{ records.total }}
                </div>
                <div class="flex gap-2 items-center">
                    <!-- Previous Button -->
                    <Link v-if="records.prev_page_url" :href="records.prev_page_url">
                        ← Previous
                    </Link>
                    <span v-else
                        class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
                        ← Previous
                    </span>

                    <!-- Page Numbers (Compact dengan visibleLinks) -->
                    <template v-for="link in visibleLinks" :key="link.label">
                        <Link v-if="link.url && !link.label.includes('Previous') && !link.label.includes('Next')"
                            :href="link.url" :class="link.active ? 'bg-blue-500 text-white' : 'hover:bg-gray-100'"
                            class="px-3 py-1 border border-gray-300 rounded text-sm" v-html="link.label" />
                        <span v-else-if="link.label === '...'" class="px-2 text-gray-500">...</span>
                        <span v-else
                            class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed"
                            v-html="link.label" />
                    </template>

                    <!-- Next Button -->
                    <Link v-if="records.next_page_url" :href="records.next_page_url">
                        Next →
                    </Link>
                </div>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-6 border-b border-gray-200 sticky top-0 bg-white">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ isEditing ? 'Edit Training Records' : 'Tambah Training Records' }}
                    </h3>
                </div>

                <form @submit.prevent="submit" class="p-6 space-y-4">
                    <!-- Row 1 - Kelompok -->
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kelompok</label>
                            <input v-model="form.kelompok" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.kelompok" class="text-red-600 text-sm mt-1">{{ form.errors.kelompok }}
                            </p>
                        </div>
                    </div>

                    <!-- Row 2 - Employee Info -->
                    <div class="grid grid-cols-4 gap-4">
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Karyawan</label>
                            <input ref="karyawanInputRef" v-model="form.nama_karyawan"
                                @input="searchKaryawan(form.nama_karyawan)" @blur="closeKaryawanDropdown" type="text"
                                autocomplete="off"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Ketik nama karyawan (bisa manual)..." />
                            <p v-if="form.errors.nama_karyawan" class="text-red-600 text-sm mt-1">{{
                                form.errors.nama_karyawan }}</p>
                            <p v-if="!form.errors.nama_karyawan" class="text-gray-500 text-xs mt-1">
                                Bisa diketik manual atau pilih dari dropdown
                            </p>

                            <!-- Autocomplete Dropdown -->
                            <div v-if="showKaryawanDropdown && karyawanSearchResults.length > 0"
                                class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                <div v-for="karyawan in karyawanSearchResults" :key="karyawan.id"
                                    @click="selectKaryawan(karyawan)"
                                    class="px-4 py-3 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0">
                                    <div class="font-medium text-gray-900">{{ karyawan.nama_karyawan }}</div>
                                    <div class="text-xs text-gray-500">
                                        NIK: {{ karyawan.nik }} | {{ karyawan.jabatan }} | {{ karyawan.department }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">ID NO</label>
                            <input v-model="form.id_no" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="NIK karyawan" />
                            <p v-if="form.errors.id_no" class="text-red-600 text-sm mt-1">{{ form.errors.id_no }}</p>
                            <p v-if="!form.errors.id_no" class="text-gray-500 text-xs mt-1">Bisa diedit</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                            <input v-model="form.position" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Jabatan karyawan" />
                            <p v-if="form.errors.position" class="text-red-600 text-sm mt-1">{{ form.errors.position }}
                            </p>
                            <p v-if="!form.errors.position" class="text-gray-500 text-xs mt-1">Bisa diedit</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                            <input v-model="form.department" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Department karyawan" />
                            <p v-if="form.errors.department" class="text-red-600 text-sm mt-1">{{ form.errors.department
                            }}</p>
                            <p v-if="!form.errors.department" class="text-gray-500 text-xs mt-1">Bisa diedit</p>
                        </div>
                    </div>

                    <!-- Training Details Section -->
                    <div class="border-t pt-4">
                        <h4 class="text-sm font-semibold text-gray-900 mb-4">Training Details</h4>

                        <!-- Add Training Detail Form -->
                        <div class="bg-gray-50 p-4 rounded mb-4 space-y-3">
                            <div class="grid grid-cols-5 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">No Training</label>
                                    <input v-model="trainingDetailForm.no_training" type="text"
                                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                                    <input v-model="trainingDetailForm.tanggal" type="date"
                                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                    <p class="text-gray-500 text-xs mt-1">Bisa tahun berapapun</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                    <input v-model="trainingDetailForm.description" type="text"
                                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Instructure</label>
                                    <input v-model="trainingDetailForm.instructure" type="text"
                                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                                    <select v-model="trainingDetailForm.remarks"
                                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="Internal">Internal</option>
                                        <option value="Eksternal">Eksternal</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex justify-end">
                                <button type="button" @click="addTrainingDetail"
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium">
                                    Tambah
                                </button>
                            </div>
                        </div>

                        <!-- Training Details List -->
                        <div class="space-y-2">
                            <div v-for="(detail, index) in form.training_details" :key="index"
                                class="flex items-center justify-between gap-2 bg-blue-50 border border-blue-200 px-3 py-2 rounded-full text-sm">
                                <span class="text-blue-900">{{ getTrainingDetailDisplay(detail) }}</span>
                                <button type="button" @click="removeTrainingDetail(index)"
                                    class="text-blue-600 hover:text-blue-800 font-bold">
                                    ×
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2 justify-end pt-4 border-t">
                        <button @click="closeModal" type="button"
                            class="px-4 py-2 border border-gray-300 rounded text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" :disabled="form.processing"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium transition disabled:bg-gray-400">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Detail Modal -->

        <div v-if="showDetailModal && detailData"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] flex flex-col">
                <div class="p-6 border-b-2 border-gray-900 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Detail</h3>
                    <button @click="closeDetailModal"
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm font-medium">
                        Close
                    </button>
                </div>



                <div class="p-6 overflow-y-auto flex-1">
                    <!-- Employee Information Section -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Employee Information</h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Name :</span>
                                <span class="ml-2 font-medium text-gray-900">{{ detailData.nama_karyawan }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">ID NO :</span>
                                <span class="ml-2 font-medium text-gray-900">{{ detailData.id_no }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Department :</span>
                                <span class="ml-2 font-medium text-gray-900">{{ detailData.department }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Position :</span>
                                <span class="ml-2 font-medium text-gray-900">{{ detailData.position }}</span>
                            </div>
                        </div>
                    </div>
                    <!-- Training Details Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">No Training</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Date</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Description Of
                                        Training
                                    </th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Instructure</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Remarks</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Actions</th>

                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(detail, index) in paginatedTrainingDetails" :key="index">
                                    <td class="border border-gray-300 px-4 py-2 text-sm">
                                        {{ (detailCurrentPage - 1) * detailPerPage + index + 1 }}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-2 text-sm">
                                        <template v-if="editingDetailIndex === index">
                                            <input v-model="editingDetailForm.no_training" type="text"
                                                class="w-full border border-blue-300 rounded px-2 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500" />
                                        </template>
                                        <template v-else>
                                            {{ detail.no_training }}
                                        </template>
                                    </td>

                                    <td class="border border-gray-300 px-4 py-2 text-sm">
                                        <template v-if="editingDetailIndex === index">
                                            <input v-model="editingDetailForm.tanggal" type="date"
                                                class="w-full border border-blue-300 rounded px-2 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500" />
                                        </template>
                                        <template v-else>
                                            {{ formatDate(detail.tanggal) }}
                                        </template>
                                    </td>

                                    <td class="border border-gray-300 px-4 py-2 text-sm">
                                        <template v-if="editingDetailIndex === index">
                                            <input v-model="editingDetailForm.description" type="text"
                                                class="w-full border border-blue-300 rounded px-2 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500" />
                                        </template>
                                        <template v-else>
                                            {{ detail.description }}
                                        </template>
                                    </td>

                                    <td class="border border-gray-300 px-4 py-2 text-sm">
                                        <template v-if="editingDetailIndex === index">
                                            <input v-model="editingDetailForm.instructure" type="text"
                                                class="w-full border border-blue-300 rounded px-2 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500" />
                                        </template>
                                        <template v-else>
                                            {{ detail.instructure }}
                                        </template>
                                    </td>

                                    <td class="border border-gray-300 px-4 py-2 text-sm">
                                        <template v-if="editingDetailIndex === index">
                                            <select v-model="editingDetailForm.remarks"
                                                class="w-full border border-blue-300 rounded px-2 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                                                <option value="Internal">Internal</option>
                                                <option value="Eksternal">Eksternal</option>
                                            </select>
                                        </template>
                                        <template v-else>
                                            {{ detail.remarks }}
                                        </template>
                                    </td>

                                    <td class="border border-gray-300 px-4 py-2 text-sm text-center">
                                        <template v-if="editingDetailIndex === index">

                                            <button @click="cancelEditDetail()"
                                                class="text-gray-600 hover:text-gray-800 font-bold mr-2" title="Cancel">
                                                ✕
                                            </button>
                                            <button @click="saveEditDetail(index)"
                                                class="text-green-600 hover:text-green-800 font-bold" title="Save">
                                                ✓
                                            </button>
                                        </template>
                                        <template v-else>
                                            <button @click="openEditDetail(detail, index)"
                                                class="text-yellow-600 hover:text-yellow-800 font-bold mr-2"
                                                title="Edit" v-if="canUpdate">
                                                ✎
                                            </button>
                                            <button @click="deleteDetail(index)"
                                                class="text-red-600 hover:text-red-800 font-bold" title="Delete"
                                                v-if="canDelete">
                                                🗑️
                                            </button>
                                        </template>
                                    </td>
                                </tr>
                                <tr v-if="paginatedTrainingDetails.length === 0">
                                    <td colspan="7"
                                        class="border border-gray-300 px-4 py-4 text-center text-sm text-gray-500">
                                        No training details available
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="totalDetailPages > 1"
                        class="flex justify-between items-center mt-4 pt-4 border-t border-gray-200">
                        <div class="text-sm text-gray-600">
                            Showing {{ (detailCurrentPage - 1) * detailPerPage + 1 }} -
                            {{ Math.min(detailCurrentPage * detailPerPage, detailData.training_details?.length || 0) }}
                            of {{ detailData.training_details?.length || 0 }} entries
                        </div>
                        <div class="flex gap-2">
                            <!-- Previous Button -->
                            <button @click="prevDetailPage" :disabled="detailCurrentPage === 1"
                                class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                                ←
                            </button>

                            <!-- Page Numbers dengan Ellipsis -->
                            <template v-for="(page, index) in visibleDetailPages" :key="index">
                                <!-- Ellipsis -->
                                <span v-if="page === '...'" class="px-2 py-1 text-gray-500 select-none">
                                    ...
                                </span>

                                <!-- Page Button -->
                                <button v-else @click="goToDetailPage(page)"
                                    class="px-3 py-1 border border-gray-300 rounded text-sm"
                                    :class="detailCurrentPage === page ? 'bg-blue-500 text-white' : 'hover:bg-gray-100'">
                                    {{ page }}
                                </button>
                            </template>

                            <!-- Next Button -->
                            <button @click="nextDetailPage" :disabled="detailCurrentPage === totalDetailPages"
                                class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                                →
                            </button>
                        </div>
                    </div>


                </div>
            </div>
        </div>


    </DashboardLayout>
</template>
