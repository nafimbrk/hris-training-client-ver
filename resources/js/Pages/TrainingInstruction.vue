<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import axios from 'axios';

const props = defineProps({
    instructions: {
        type: Object,
        default: () => ({})
    },
    filters: {
        type: Object,
        default: () => ({})
    },
    years: {
        type: Array,
        default: () => []
    },
    userRole: { type: String, required: true },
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
const detailParticipantPage = ref(1);
const detailEquipmentPage = ref(1);
const itemsPerPage = 10;

const paginatedDetailParticipants = computed(() => {
    if (!detailData.value || !detailData.value.participants) return [];
    const start = (detailParticipantPage.value - 1) * itemsPerPage;
    return detailData.value.participants.slice(start, start + itemsPerPage);
});

const paginatedDetailEquipment = computed(() => {
    if (!detailData.value || !detailData.value.equipment) return [];
    const start = (detailEquipmentPage.value - 1) * itemsPerPage;
    return detailData.value.equipment.slice(start, start + itemsPerPage);
});

const totalDetailParticipantPages = computed(() => {
    if (!detailData.value || !detailData.value.participants) return 1;
    return Math.ceil(detailData.value.participants.length / itemsPerPage);
});

const totalDetailEquipmentPages = computed(() => {
    if (!detailData.value || !detailData.value.equipment) return 1;
    return Math.ceil(detailData.value.equipment.length / itemsPerPage);
});

const form = useForm({
    kelompok: 'PT. Pipa Mas Putih',
    tempat: '',
    tanggal: '',
    waktu_dari: '',
    waktu_sampai: '',
    judul_pelatihan: '',
    tujuan: '',
    instruktur: '',
    dipersiapkan_oleh: '',
    disetujui_oleh: '',
    participants: [],
    equipment: [],
});

const searchForm = useForm({
    search: props.filters?.search || '',
    year: props.filters?.year || new Date().getFullYear().toString(),
    per_page: props.filters?.per_page || 10
});

const participantSearch = ref('');
const equipmentSearch = ref('');
const selectedParticipants = ref([]);
const selectedEquipment = ref([]);

// Autocomplete variables for participant (from karyawan table)
const showKaryawanDropdown = ref(false);
const karyawanSearchResults = ref([]);
const karyawanInputRef = ref(null);

const availableEquipment = ref([
    'Alat Tulis',
    'Proyektor',
    'Whiteboard',
    'Laptop',
    'Printer',
    'Kamera',
    'Mikrofon'
]);

const openModal = () => {
    isEditing.value = false;
    form.reset();
    selectedParticipants.value = [];
    selectedEquipment.value = [];
    participantSearch.value = '';
    equipmentSearch.value = '';
    // Reset karyawan dropdown states
    karyawanSearchResults.value = [];
    showKaryawanDropdown.value = false;
    showModal.value = true;
};

const openEditModal = (item) => {
    isEditing.value = true;
    editingId.value = item.id;
    form.kelompok = item.kelompok;
    form.tempat = item.tempat;
    form.tanggal = item.tanggal ? new Date(item.tanggal).toISOString().split('T')[0] : '';
    form.waktu_dari = item.waktu_dari ? item.waktu_dari.substring(0, 5) : '';
    form.waktu_sampai = item.waktu_sampai ? item.waktu_sampai.substring(0, 5) : '';
    form.judul_pelatihan = item.judul_pelatihan;
    form.tujuan = item.tujuan;
    form.instruktur = item.instruktur;
    form.dipersiapkan_oleh = item.dipersiapkan_oleh;
    form.disetujui_oleh = item.disetujui_oleh;
    selectedParticipants.value = item.participants || [];
    selectedEquipment.value = item.equipment || [];
    form.participants = item.participants || [];
    form.equipment = item.equipment || [];
    showModal.value = true;
};

// ===== PAGINATION: Manual Range Generator dengan Ellipsis =====
const paginationRange = computed(() => {
    const currentPage = props.instructions.current_page || 1;
    const lastPage = props.instructions.last_page || 1;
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

// Helper untuk build URL dengan page parameter (Inertia-friendly)
const buildPageUrl = (page) => {
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    
    // Preserve other query params (search, year, per_page, etc.)
    if (searchForm.search) url.searchParams.set('search', searchForm.search);
    if (searchForm.year) url.searchParams.set('year', searchForm.year);
    if (searchForm.per_page) url.searchParams.set('per_page', searchForm.per_page);
    
    return url.pathname + url.search;
};
// ===== END PAGINATION =====
// ===== END PAGINATION FILTER =====
// ===== END PAGINATION FILTER =====
const closeModal = () => {
    showModal.value = false;
    form.reset();
    selectedParticipants.value = [];
    selectedEquipment.value = [];
    participantSearch.value = '';
    equipmentSearch.value = '';
    // Reset karyawan dropdown states
    karyawanSearchResults.value = [];
    showKaryawanDropdown.value = false;
};

const openDetailModal = (item) => {
    detailData.value = item;
    showDetailModal.value = true;
};

const closeDetailModal = () => {
    showDetailModal.value = false;
    detailData.value = null;
    detailParticipantPage.value = 1;
    detailEquipmentPage.value = 1;
};

const addParticipant = (participant) => {
    // Support both string and object formats
    const exists = selectedParticipants.value.find(p => {
        if (typeof p === 'string' && typeof participant === 'string') {
            return p === participant;
        } else if (typeof p === 'object' && typeof participant === 'object') {
            return p.nama_karyawan === participant.nama_karyawan;
        } else {
            return p === participant;
        }
    });
    if (!exists) {
        selectedParticipants.value.push(participant);
        form.participants = selectedParticipants.value;
    }
    participantSearch.value = '';
};

const removeParticipant = (index) => {
    selectedParticipants.value.splice(index, 1);
    form.participants = selectedParticipants.value;
};

const addEquipment = (equipment) => {
    if (!selectedEquipment.value.includes(equipment)) {
        selectedEquipment.value.push(equipment);
        form.equipment = selectedEquipment.value;
    }
    equipmentSearch.value = '';
};

const removeEquipment = (index) => {
    selectedEquipment.value.splice(index, 1);
    form.equipment = selectedEquipment.value;
};

// Search karyawan function
const searchKaryawan = async (query) => {
    if (query.length < 2) {
        karyawanSearchResults.value = [];
        showKaryawanDropdown.value = false;
        return;
    }

    try {
        const response = await axios.get(route('training-instruction.search-karyawan'), {
            params: { q: query }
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
    const participant = {
        nama_karyawan: karyawan.nama_karyawan,
        nik: karyawan.nik,
        jabatan: karyawan.jabatan,
        department: karyawan.department
    };
    addParticipant(participant);
    showKaryawanDropdown.value = false;
    karyawanSearchResults.value = [];
};

// Close dropdown helpers
const closeKaryawanDropdown = () => {
    setTimeout(() => {
        showKaryawanDropdown.value = false;
    }, 200);
};

const filteredParticipants = () => {
    if (!participantSearch.value) return [];
    return karyawanSearchResults.value.filter(
        k => k.nama_karyawan.toLowerCase().includes(participantSearch.value.toLowerCase())
            && !selectedParticipants.value.find(sp => sp.nama_karyawan === k.nama_karyawan)
    );
};

const filteredEquipment = () => {
    if (!equipmentSearch.value) return [];
    return availableEquipment.value.filter(
        e => e.toLowerCase().includes(equipmentSearch.value.toLowerCase())
            && !selectedEquipment.value.includes(e)
    );
};

const submit = () => {
    form.participants = selectedParticipants.value;
    form.equipment = selectedEquipment.value;
    if (isEditing.value) {
        form.post(route('training-instruction.update', editingId.value), {
            onSuccess: () => closeModal()
        });
    } else {
        form.post(route('training-instruction.store'), {
            onSuccess: () => closeModal()
        });
    }
};

const deleteInstruction = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        form.delete(route('training-instruction.destroy', id));
    }
};

const handleSearch = () => {
    searchForm.get(route('training-instruction.index'));
};

const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
};

const formatTime = (time) => {
    if (!time) return '';
    return time.substring(0, 5);
};

const exportPDF = () => {
    const params = new URLSearchParams();
    if (searchForm.search) params.append('search', searchForm.search);
    const queryString = params.toString();
    window.open(route('training-instruction.export-pdf') + (queryString ? '?' + queryString : ''), '_blank');
};

const exportExcel = () => {
    const params = new URLSearchParams();
    if (searchForm.search) params.append('search', searchForm.search);
    const queryString = params.toString();
    window.open(route('training-instruction.export-excel') + (queryString ? '?' + queryString : ''), '_blank');
};

const exportPDFById = (id) => {
    window.open(route('training-instruction.export-pdf-id', id), '_blank');
};

const exportExcelById = (id) => {
    window.open(route('training-instruction.export-excel-id', id), '_blank');
};
</script>

<template>

    <Head title="Training Instruction" />

    <DashboardLayout>
        <div class="bg-white">
            <!-- Header -->
            <div class="flex justify-between items-center p-8 border-b-2 border-gray-900">
                <h2 class="text-3xl font-bold text-gray-900">Training Instruction</h2>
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

                    <!-- Search -->
                    <div class="flex items-center gap-2 flex-1">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input v-model="searchForm.search" @keyup.enter="handleSearch" type="text"
                            placeholder="Search Judul Pelatihan"
                            class="flex-1 border border-gray-300 rounded px-3 py-2 text-sm" />
                    </div>

                    <!-- Year Filter -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-700">Year</label>
                        <select v-model="searchForm.year" @change="handleSearch"
                            class="border border-gray-300 rounded px-3 py-2 text-sm">
                            <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
                        </select>
                    </div>

                    <!-- Buttons -->

                    <button @click="openModal"
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm font-medium transition">
                        + Add Instruction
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
                                Tempat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Judul Pelatihan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Tujuan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Instruktur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="(item, index) in instructions.data" :key="item.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">{{ (instructions.current_page - 1) *
                                instructions.per_page + index + 1 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.kelompok }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.tempat }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ formatDate(item.tanggal) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ formatTime(item.waktu_dari) }} - {{
                                formatTime(item.waktu_sampai) }} WIB</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.judul_pelatihan }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.tujuan }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.instruktur }}</td>
                            <td class="px-6 py-4 text-sm space-x-1 flex">
                                <button v-if="canUpdate" @click="openEditModal(item)"
                                    class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-black rounded text-xs font-medium transition">
                                    Edit
                                </button>
                                <button v-if="canDelete" @click="deleteInstruction(item.id)"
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
        {{ instructions.from }} - {{ instructions.to }} of {{ instructions.total }}
    </div>
    <div class="flex gap-2 items-center">
        <!-- Previous Button -->
        <Link v-if="instructions.prev_page_url" :href="instructions.prev_page_url"
            class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100">
            ← Previous
        </Link>
        <span v-else
            class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
            ← Previous
        </span>

        <!-- Page Numbers (Manual Range dengan Ellipsis) -->
        <template v-for="(page, index) in paginationRange" :key="index">
            <Link v-if="page !== '...'" 
                :href="buildPageUrl(page)"
                :class="[
                    'px-3 py-1 border border-gray-300 rounded text-sm',
                    page === instructions.current_page 
                        ? 'bg-blue-500 text-white' 
                        : 'hover:bg-gray-100'
                ]">
                {{ page }}
            </Link>
            <span v-else class="px-2 text-gray-500 select-none">...</span>
        </template>

        <!-- Next Button -->
        <Link v-if="instructions.next_page_url" :href="instructions.next_page_url"
            class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100">
            Next →
        </Link>
        <span v-else
            class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
            Next →
        </span>
    </div>
</div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-5xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-6 border-b border-gray-200 sticky top-0 bg-white">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ isEditing ? 'Edit Training Instruction' : 'Tambah Training Instruction' }}
                    </h3>
                </div>

                <form @submit.prevent="submit" class="p-6 space-y-4">
                    <!-- Row 1 -->
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Pelatihan</label>
                            <textarea v-model="form.judul_pelatihan" rows="3"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-y break-words whitespace-normal">
                    </textarea>
                            <p v-if="form.errors.judul_pelatihan" class="text-red-600 text-sm mt-1">{{
                                form.errors.judul_pelatihan }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tujuan</label>
                            <textarea v-model="form.tujuan" rows="3"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-y break-words whitespace-normal">
                    </textarea>
                            <p v-if="form.errors.tujuan" class="text-red-600 text-sm mt-1">{{ form.errors.tujuan }}</p>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="grid grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                            <input v-model="form.tanggal" type="date"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.tanggal" class="text-red-600 text-sm mt-1">{{ form.errors.tanggal }}
                            </p>
                            <p v-if="!form.errors.tanggal" class="text-gray-500 text-xs mt-1">Bisa tahun berapapun</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Dari</label>
                            <input v-model="form.waktu_dari" type="time"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.waktu_dari" class="text-red-600 text-sm mt-1">{{ form.errors.waktu_dari
                            }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">-</label>
                            <div class="pt-2 text-center">-</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Sampai</label>
                            <input v-model="form.waktu_sampai" type="time"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.waktu_sampai" class="text-red-600 text-sm mt-1">{{
                                form.errors.waktu_sampai }}</p>
                        </div>
                    </div>

                    <!-- Row 3 -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tempat</label>
                            <input v-model="form.tempat" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.tempat" class="text-red-600 text-sm mt-1">{{ form.errors.tempat }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kelompok</label>
                            <input v-model="form.kelompok" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.kelompok" class="text-red-600 text-sm mt-1">{{ form.errors.kelompok }}
                            </p>
                        </div>
                    </div>

                    <!-- Row 4 -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Instruktur</label>
                            <input v-model="form.instruktur" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.instruktur" class="text-red-600 text-sm mt-1">{{ form.errors.instruktur
                            }}</p>
                        </div>
                        <div></div>
                    </div>

                    <!-- Row 5 -->
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dipersiapkan Oleh</label>
                            <input v-model="form.dipersiapkan_oleh" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.dipersiapkan_oleh" class="text-red-600 text-sm mt-1">{{
                                form.errors.dipersiapkan_oleh }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Disetujui Oleh</label>
                            <input v-model="form.disetujui_oleh" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.disetujui_oleh" class="text-red-600 text-sm mt-1">{{
                                form.errors.disetujui_oleh }}</p>
                        </div>
                    </div>

                    <!-- Two Column Section for Participants and Equipment -->
                    <div class="grid grid-cols-2 gap-4 border-t pt-4">
                        <!-- Participants Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Peserta</label>
                            <div class="flex gap-2 mb-3">
                                <div class="flex-1 relative">
                                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input v-model="participantSearch" @input="searchKaryawan(participantSearch)"
                                        @blur="closeKaryawanDropdown" type="text" autocomplete="off"
                                        placeholder="Ketik nama peserta (dari karyawan)..."
                                        class="w-full border border-gray-300 rounded px-3 py-2 pl-10 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                    <p v-if="form.errors.participants" class="text-red-600 text-sm mt-1">{{
                                        form.errors.participants }}</p>
                                    <p v-if="!form.errors.participants" class="text-gray-500 text-xs mt-1">
                                        Bisa diketik manual atau pilih dari dropdown karyawan
                                    </p>

                                    <!-- Karyawan Autocomplete Dropdown -->
                                    <div v-if="showKaryawanDropdown && karyawanSearchResults.length > 0"
                                        class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                        <div v-for="karyawan in karyawanSearchResults" :key="karyawan.id"
                                            @click="selectKaryawan(karyawan)"
                                            class="px-4 py-3 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0">
                                            <div class="font-medium text-gray-900">{{ karyawan.nama_karyawan }}</div>
                                            <div class="text-xs text-gray-500">
                                                NIK: {{ karyawan.nik }} | {{ karyawan.jabatan }} | {{
                                                    karyawan.department }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" @click="() => {
                                    const karyawan = karyawanSearchResults.find(k => k.nama_karyawan.toLowerCase() === participantSearch.toLowerCase());
                                    if (karyawan) selectKaryawan(karyawan);
                                }" v-if="participantSearch && !karyawanSearchResults.find(k => selectedParticipants.find(sp => sp.nama_karyawan === k.nama_karyawan))"
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium">
                                    Pilih
                                </button>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <div v-for="(participant, index) in selectedParticipants"
                                    :key="participant.nama_karyawan || index"
                                    class="flex items-center gap-2 bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                    <span>{{ participant.nama_karyawan || participant }}</span>
                                    <button type="button" @click="removeParticipant(index)"
                                        class="text-blue-600 hover:text-blue-800 font-bold">
                                        ×
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Equipment Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Perlengkapan Pelatihan</label>
                            <div class="flex gap-2 mb-3">
                                <div class="flex-1 relative">
                                    <input v-model="equipmentSearch" type="text" placeholder="Search Perlengkapan"
                                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                    <div v-if="filteredEquipment().length > 0"
                                        class="absolute top-full left-0 right-0 bg-white border border-gray-300 rounded mt-1 z-20 max-h-40 overflow-y-auto">
                                        <div v-for="equip in filteredEquipment()" :key="equip"
                                            @click="addEquipment(equip)"
                                            class="px-3 py-2 hover:bg-gray-100 cursor-pointer text-sm">
                                            {{ equip }}
                                        </div>
                                    </div>
                                </div>
                                <button type="button" @click="addEquipment(equipmentSearch)"
                                    v-if="equipmentSearch && !selectedEquipment.includes(equipmentSearch)"
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium">
                                    Tambah
                                </button>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <div v-for="(equip, index) in selectedEquipment" :key="index"
                                    class="flex items-center gap-2 bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">
                                    <span>{{ equip }}</span>
                                    <button type="button" @click="removeEquipment(index)"
                                        class="text-purple-600 hover:text-purple-800 font-bold">
                                        ×
                                    </button>
                                </div>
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
            <div class="bg-white rounded-lg shadow-xl max-w-5xl w-full max-h-[90vh] flex flex-col">
                <div class="p-6 border-b-2 border-gray-900 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Detail</h3>
                    <button @click="closeDetailModal"
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm font-medium">
                        Close
                    </button>
                </div>

                <div class="p-6 space-y-6 overflow-y-auto flex-1">

                    <!-- Informasi Training -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Judul Pelatihan
                            </label>
                            <textarea :value="detailData.judul_pelatihan" readonly rows="2"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-gray-50 resize-none">
                    </textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tujuan
                            </label>
                            <textarea :value="detailData.tujuan" readonly rows="2"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-gray-50 resize-none">
                    </textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tanggal
                            </label>
                            <input type="text" :value="formatDate(detailData.tanggal)" readonly
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-gray-50" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Waktu
                            </label>
                            <input type="text"
                                :value="formatTime(detailData.waktu_dari) + ' - ' + formatTime(detailData.waktu_sampai) + ' WIB'"
                                readonly class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-gray-50" />
                        </div>

                    </div>
                    <!-- Prepared by and Approved by -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dipersiapkan Oleh :</label>
                            <input type="text" :value="detailData.dipersiapkan_oleh" readonly
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-gray-50" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Disetujui Oleh :</label>
                            <input type="text" :value="detailData.disetujui_oleh" readonly
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-gray-50" />
                        </div>
                    </div>

                    <!-- Participants Table -->
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Nama Peserta</h4>
                        <table class="w-full border-collapse border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Nama Peserta</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(participant, index) in paginatedDetailParticipants"
                                    :key="participant.nama_karyawan || index">
                                    <td class="border border-gray-300 px-4 py-2 text-sm">{{ (detailParticipantPage - 1)
                                        * itemsPerPage + index + 1 }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-sm">{{ participant.nama_karyawan ||
                                        participant }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- Pagination -->
                        <div class="flex justify-between items-center mt-3">
                            <div class="text-sm text-gray-600">
                                {{ (detailParticipantPage - 1) * itemsPerPage + 1 }} -
                                {{ Math.min(detailParticipantPage * itemsPerPage, detailData.participants.length) }}
                                of {{ detailData.participants.length }}
                            </div>
                            <div class="flex gap-2 items-center">
                                <!-- Previous -->
                                <button @click="detailParticipantPage--" :disabled="detailParticipantPage === 1"
                                    class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100 disabled:opacity-50">
                                    ←
                                </button>

                                <!-- Page Numbers -->
                                <button v-for="page in totalDetailParticipantPages" :key="page"
                                    @click="detailParticipantPage = page" :class="[
                                        'px-3 py-1 border border-gray-300 rounded text-sm',
                                        page === detailParticipantPage
                                            ? 'bg-blue-500 text-white'
                                            : 'hover:bg-gray-100'
                                    ]">
                                    {{ page }}
                                </button>

                                <!-- Next -->
                                <button @click="detailParticipantPage++"
                                    :disabled="detailParticipantPage === totalDetailParticipantPages"
                                    class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100 disabled:opacity-50">
                                    →
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Equipment Table -->
                    <div class="max-w-md">
                        <h4 class="font-semibold text-gray-900 mb-3">Perlengkapan Pelatihan</h4>
                        <table class="w-full border-collapse border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Perlengkapan
                                        Pelatihan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(equip, index) in paginatedDetailEquipment" :key="index">
                                    <td class="border border-gray-300 px-4 py-2 text-sm">{{ (detailEquipmentPage - 1) *
                                        itemsPerPage + index + 1 }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-sm">{{ equip }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- Pagination -->
                        <div v-if="totalDetailEquipmentPages > 1" class="flex justify-center gap-2 mt-3">
                            <button v-for="page in totalDetailEquipmentPages" :key="page"
                                @click="detailEquipmentPage = page"
                                :class="page === detailEquipmentPage ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-900'"
                                class="px-3 py-1 rounded text-sm font-medium">
                                {{ page }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
