<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    evaluations: {
        type: Object,
        default: () => ({})
    },
    filters: {
        type: Object,
        default: () => ({})
    },
    years: { type: Array, default: () => [] },
    userRole: { type: String, required: true },
});

const canCreate = computed(() => true);
const canUpdate = computed(() => {
    const roles = ['HRD Training Batam', 'HRD Manajer Jakarta', 'HRD Asisten Manajer Jakarta', 'HRD Personalia Batam', 'HRD Payroll Batam'];
    return roles.includes(props.userRole);
});
const canDelete = computed(() => {
    const roles = ['HRD Training Batam', 'HRD Manajer Jakarta', 'HRD Personalia Batam'];
    return roles.includes(props.userRole);
});

const showModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const showDetailModal = ref(false);
const detailData = ref(null);

// Autocomplete variables for evaluator (penilai)
const showPenilaiDropdown = ref(false);
const penilaiSearchResults = ref([]);

// Autocomplete variables for participant (peserta)
const showPesertaDropdown = ref(false);
const pesertaSearchResults = ref([]);

// Fungsi untuk menghitung rata-rata dari array nilai
const calculateAverage = (trainingArray) => {
    // Ambil hanya 5 subject pertama (indeks 0-4) untuk perhitungan
    const relevantValues = trainingArray.slice(0, 5).map(item =>
        parseFloat(item.nilai) || 0
    );

    const sum = relevantValues.reduce((acc, val) => acc + val, 0);
    const count = relevantValues.filter(val => val > 0).length;

    return count > 0 ? (sum / count).toFixed(2) : '0.00';
};

// Fungsi untuk menghitung nilai konversi berdasarkan rata-rata
const calculateConversion = (average) => {
    const avg = parseFloat(average);

    if (avg >= 3.67) return 'A';
    else if (avg >= 3.33) return 'A-';
    else if (avg >= 3.00) return 'B+';
    else if (avg >= 2.67) return 'B';
    else if (avg >= 2.33) return 'B-';
    else if (avg >= 2.00) return 'C+';
    else if (avg >= 1.67) return 'C';
    else if (avg >= 1.33) return 'C-';
    else if (avg >= 1.00) return 'D+';
    else if (avg >= 0.67) return 'D';
    else return 'E';
};

// Computed untuk rata-rata before training
const beforeAverage = computed(() => {
    return calculateAverage(form.before_training);
});

// Computed untuk rata-rata after training
const afterAverage = computed(() => {
    return calculateAverage(form.after_training);
});

// Computed untuk konversi before training
const beforeConversion = computed(() => {
    return calculateConversion(beforeAverage.value);
});

// Computed untuk konversi after training
const afterConversion = computed(() => {
    return calculateConversion(afterAverage.value);
});


const form = useForm({
    tanggal: '',
    judul_pelatihan: '',
    nama_penilai: '',
    departemen: '',
    jabatan: '',
    metode_evaluasi: '',
    before_training: [
        { subject: 'Penguasaan kompetensi terhadap materi pelatihan', nilai: '' },
        { subject: 'Pengaplikasian ke pekerjaan', nilai: '' },
        { subject: 'Tingkat Keberhasilan dalam melakukan pekerjaan', nilai: '' },
        { subject: 'Dampak terhadap pekerjaan', nilai: '' },
        { subject: 'Dampak terhadap kinerja Departemen', nilai: '' },
        { subject: 'Nilai Rata-Rata', nilai: '' },
        { subject: 'Nilai Konversi', nilai: '' },
    ],
    after_training: [
        { subject: 'Penguasaan kompetensi terhadap materi pelatihan', nilai: '' },
        { subject: 'Pengaplikasian ke pekerjaan', nilai: '' },
        { subject: 'Tingkat Keberhasilan dalam melakukan pekerjaan', nilai: '' },
        { subject: 'Dampak terhadap pekerjaan', nilai: '' },
        { subject: 'Dampak terhadap kinerja Departemen', nilai: '' },
        { subject: 'Nilai Rata-Rata', nilai: '' },
        { subject: 'Nilai Konversi', nilai: '' },
    ],
    komentar: '',
    training_ulang: 'Tidak',
    nama_peserta: '',
    peserta_nik: '',
    departemen_peserta: '',
    seksi_peserta: '',
    jabatan_peserta: '',
});

// Watch untuk update nilai rata-rata dan konversi otomatis
import { watch } from 'vue';

watch(() => form.before_training, (newVal) => {
    // Update nilai rata-rata dan konversi otomatis
    form.before_training[5].nilai = beforeAverage.value;
    form.before_training[6].nilai = beforeConversion.value;
}, { deep: true });

watch(() => form.after_training, (newVal) => {
    form.after_training[5].nilai = afterAverage.value;
    form.after_training[6].nilai = afterConversion.value;
}, { deep: true });

const searchForm = useForm({
    search: props.filters?.search || '',
    per_page: props.filters?.per_page || 10,
    branch: props.filters?.branch || '',
    year: props.filters?.year || 'all',
});

const visibleLinks = computed(() => {
    const links = props.evaluations.links || [];
    const lastPage = props.evaluations.last_page || 1;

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

const paginationRange = computed(() => {
    const currentPage = props.evaluations.current_page || 1;
    const lastPage = props.evaluations.last_page || 1;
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

// Helper untuk build URL dengan page parameter
const buildPageUrl = (page) => {
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    return url.pathname + url.search;
};


const openModal = () => {
    isEditing.value = false;
    form.reset();
    // Reset participant dropdown states
    penilaiSearchResults.value = [];
    pesertaSearchResults.value = [];
    showPenilaiDropdown.value = false;
    showPesertaDropdown.value = false;
    showModal.value = true;
};

const openEditModal = (item) => {
    isEditing.value = true;
    editingId.value = item.id;
    form.judul_pelatihan = item.judul_pelatihan;
    form.nama_penilai = item.nama_penilai;
    form.penilai_nik = item.penilai_nik || '';
    form.departemen = item.departemen;
    form.jabatan = item.jabatan;
    form.tanggal = item.tanggal
        ? new Date(item.tanggal).toISOString().split('T')[0]
        : '';
    form.before_training = item.before_training || form.before_training;
    form.after_training = item.after_training || form.after_training;
    form.komentar = item.komentar || '';
    form.training_ulang = item.training_ulang || 'Tidak';
    form.nama_peserta = item.nama_peserta || '';
    form.peserta_nik = item.peserta_nik || '';
    form.departemen_peserta = item.departemen_peserta || '';
    form.seksi_peserta = item.seksi_peserta || '';
    form.jabatan_peserta = item.jabatan_peserta || '';
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
    // Reset participant dropdown states
    penilaiSearchResults.value = [];
    pesertaSearchResults.value = [];
    showPenilaiDropdown.value = false;
    showPesertaDropdown.value = false;
};

const openDetailModal = (item) => {
    // Parse JSON fields if they are strings
    const beforeTraining = typeof item.before_training === 'string'
        ? JSON.parse(item.before_training)
        : (item.before_training || []);

    const afterTraining = typeof item.after_training === 'string'
        ? JSON.parse(item.after_training)
        : (item.after_training || []);

    detailData.value = {
        ...item,
        before_training: beforeTraining,
        after_training: afterTraining
    };
    showDetailModal.value = true;
};

const closeDetailModal = () => {
    showDetailModal.value = false;
    detailData.value = null;
};

// Search karyawan for evaluator (penilai)
const searchPenilai = async (query) => {
    if (query.length < 2) {
        penilaiSearchResults.value = [];
        showPenilaiDropdown.value = false;
        return;
    }

    try {
        const response = await axios.get(route('training-evaluation.search-karyawan'), {
            params: { q: query }
        });
        penilaiSearchResults.value = response.data;
        showPenilaiDropdown.value = response.data.length > 0;
    } catch (error) {
        console.error('Error searching penilai:', error);
        penilaiSearchResults.value = [];
        showPenilaiDropdown.value = false;
    }
};

// Select penilai from dropdown
const selectPenilai = (karyawan) => {
    form.nama_penilai = karyawan.nama_karyawan;
    form.penilai_nik = karyawan.nik;
    form.departemen = karyawan.department;
    form.jabatan = karyawan.jabatan;
    showPenilaiDropdown.value = false;
    penilaiSearchResults.value = [];
};

// Search karyawan for participant (peserta)
const searchPeserta = async (query) => {
    if (query.length < 2) {
        pesertaSearchResults.value = [];
        showPesertaDropdown.value = false;
        return;
    }

    try {
        const response = await axios.get(route('training-evaluation.search-karyawan'), {
            params: { q: query }
        });
        pesertaSearchResults.value = response.data;
        showPesertaDropdown.value = response.data.length > 0;
    } catch (error) {
        console.error('Error searching peserta:', error);
        pesertaSearchResults.value = [];
        showPesertaDropdown.value = false;
    }
};

// Select peserta from dropdown
const selectPeserta = (karyawan) => {
    form.nama_peserta = karyawan.nama_karyawan;
    form.peserta_nik = karyawan.nik;
    form.departemen_peserta = karyawan.department;
    form.seksi_peserta = karyawan.seksi || '';
    form.jabatan_peserta = karyawan.jabatan;
    showPesertaDropdown.value = false;
    pesertaSearchResults.value = [];
};

// Close dropdown helpers
const closePenilaiDropdown = () => {
    setTimeout(() => {
        showPenilaiDropdown.value = false;
    }, 200);
};

const closePesertaDropdown = () => {
    setTimeout(() => {
        showPesertaDropdown.value = false;
    }, 200);
};

const submit = () => {
    // Update nilai rata-rata dan konversi sebelum submit
    form.before_training[5].nilai = beforeAverage.value;
    form.before_training[6].nilai = beforeConversion.value;
    form.after_training[5].nilai = afterAverage.value;
    form.after_training[6].nilai = afterConversion.value;

    if (isEditing.value) {
        form.post(route('training-evaluation.update', editingId.value), {
            onSuccess: () => closeModal()
        });
    } else {
        form.post(route('training-evaluation.store'), {
            onSuccess: () => closeModal()
        });
    }
};

const deleteEvaluation = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        form.delete(route('training-evaluation.destroy', id));
    }
};

const handleSearch = () => {
    searchForm.get(route('training-evaluation.index'), {
        preserveState: true,
        preserveScroll: true
    });
};


const exportPDF = () => {
    const params = new URLSearchParams();
    if (searchForm.search) params.append('search', searchForm.search);
    if (searchForm.branch) params.append('branch', searchForm.branch);
    if (searchForm.year && searchForm.year !== 'all') params.append('year', searchForm.year); // ✅
    const queryString = params.toString();
    window.open(route('training-evaluation.export-pdf') + (queryString ? '?' + queryString : ''), '_blank');
};

const exportExcel = () => {
    const params = new URLSearchParams();
    if (searchForm.search) params.append('search', searchForm.search);
    if (searchForm.branch) params.append('branch', searchForm.branch);
    if (searchForm.year && searchForm.year !== 'all') params.append('year', searchForm.year); // ✅
    const queryString = params.toString();
    window.open(route('training-evaluation.export-excel') + (queryString ? '?' + queryString : ''), '_blank');
};

const exportPDFById = (id) => {
    window.open(route('training-evaluation.export-pdf-id', id), '_blank');
};

const exportExcelById = (id) => {
    window.open(route('training-evaluation.export-excel-id', id), '_blank');
};

const updateBeforeTrainingValue = (index, value) => {
    form.before_training[index].nilai = value;
};

const updateAfterTrainingValue = (index, value) => {
    form.after_training[index].nilai = value;
};


// Format tanggal: 21 Feb 2025
const formatDate = (date) => {
    if (!date) return '-';

    // Handle jika date sudah string terformat
    if (typeof date === 'string' && date.includes(' ')) {
        return date;
    }

    const d = new Date(date);
    if (isNaN(d.getTime())) return '-'; // Invalid date

    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const day = String(d.getDate()).padStart(2, '0');
    const month = months[d.getMonth()];
    const year = d.getFullYear();

    return `${day} ${month} ${year}`;
};



</script>

<template>

    <Head title="Training Evaluation" />

    <DashboardLayout>
        <div class="bg-white">
            <!-- Header -->
            <div class="flex justify-between items-center p-8 border-b-2 border-gray-900">
                <h2 class="text-3xl font-bold text-gray-900">Training Evaluation</h2>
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

                    <!-- ✅ Year Filter - TARUH SETELAH Branch Filter, SEBELUM Search -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-700">Year</label>
                        <select v-model="searchForm.year" @change="handleSearch"
                            class="border border-gray-300 rounded px-3 py-2 text-sm">
                            <option value="all">All Years</option>
                            <option v-for="year in years" :key="year" :value="year">
                                {{ year }}
                            </option>
                        </select>
                    </div>,

                    <!-- Search -->
                    <div class="flex items-center gap-2 flex-1">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input v-model="searchForm.search" @keyup.enter="handleSearch" type="text"
                            placeholder="Search Nama Peserta"
                            class="flex-1 border border-gray-300 rounded px-3 py-2 text-sm" />
                    </div>

                    <!-- Buttons -->
                    <button @click="openModal"
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm font-medium transition">
                        + Add Evaluation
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
                                Peserta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Penilai</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Judul Pelatihan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Nama Peserta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Location</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Training Ulang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Komentar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Tanggal Evaluasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="(item, index) in evaluations.data" :key="item.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">{{ (evaluations.current_page - 1) *
                                evaluations.per_page + index + 1 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.nama_peserta }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.nama_penilai }}</td>

                            <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                                {{ item.judul_pelatihan }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.nama_peserta }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ item.peserta?.lok ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.training_ulang }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 truncate max-w-xs" :title="item.komentar">
                                {{ item.komentar || '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 truncate max-w-xs" :title="item.komentar">
                                {{ formatDate(item.tanggal) }}
                            </td>
                            <td class="px-6 py-4 text-sm space-x-1 flex">
                                <button v-if="canUpdate" @click="openEditModal(item)"
                                    class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-black rounded text-xs font-medium transition">
                                    Edit
                                </button>
                                <button @click="openDetailModal(item)"
                                    class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs font-medium transition">
                                    Detail
                                </button>
                                <button v-if="canDelete" @click="deleteEvaluation(item.id)"
                                    class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs font-medium transition">
                                    Delete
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
                    {{ evaluations.from }} - {{ evaluations.to }} of {{ evaluations.total }}
                </div>
                <div class="flex gap-2 items-center">
                    <!-- Previous Button -->
                    <Link v-if="evaluations.prev_page_url" :href="evaluations.prev_page_url"
                        class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100">
                        ← Previous
                    </Link>
                    <span v-else
                        class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
                        ← Previous
                    </span>

                    <!-- Page Numbers -->
                    <template v-for="(page, index) in paginationRange" :key="index">
                        <Link v-if="page !== '...'" :href="buildPageUrl(page)" :class="[
                            'px-3 py-1 border border-gray-300 rounded text-sm',
                            page === evaluations.current_page
                                ? 'bg-blue-500 text-white'
                                : 'hover:bg-gray-100'
                        ]">
                            {{ page }}
                        </Link>
                        <span v-else class="px-2 text-gray-500">...</span>
                    </template>

                    <!-- Next Button -->
                    <Link v-if="evaluations.next_page_url" :href="evaluations.next_page_url"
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
            <div class="bg-white rounded-lg shadow-xl max-w-6xl w-full max-h-[95vh] overflow-y-auto">
                <div class="p-6 border-b border-gray-200 sticky top-0 bg-white">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ isEditing ? 'Edit Training Evaluation' : 'Tambah Training Evaluation' }}
                    </h3>
                </div>

                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <!-- Row 1: Judul Pelatihan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Pelatihan</label>
                        <input v-model="form.judul_pelatihan" type="text"
                            class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        <p v-if="form.errors.judul_pelatihan" class="text-red-600 text-sm mt-1">{{
                            form.errors.judul_pelatihan }}</p>
                    </div>



                    <!-- Tambah di dalam form modal, misal setelah Judul Pelatihan -->

                    <!-- Row 2: Evaluator Info -->
                    <div class="grid grid-cols-4 gap-4">
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penilai</label>
                            <input v-model="form.nama_penilai" @input="searchPenilai(form.nama_penilai)"
                                @blur="closePenilaiDropdown" type="text" autocomplete="off"
                                placeholder="Ketik nama penilai (bisa manual)..."
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.nama_penilai" class="text-red-600 text-sm mt-1">{{
                                form.errors.nama_penilai }}</p>
                            <p v-if="!form.errors.nama_penilai" class="text-gray-500 text-xs mt-1">
                                Bisa diketik manual atau pilih dari dropdown
                            </p>

                            <!-- Penilai Autocomplete Dropdown -->
                            <div v-if="showPenilaiDropdown && penilaiSearchResults.length > 0"
                                class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                <div v-for="karyawan in penilaiSearchResults" :key="karyawan.id"
                                    @click="selectPenilai(karyawan)"
                                    class="px-4 py-3 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0">
                                    <div class="font-medium text-gray-900">{{ karyawan.nama_karyawan }}</div>
                                    <div class="text-xs text-gray-500">
                                        NIK: {{ karyawan.nik }} | {{ karyawan.jabatan }} | {{ karyawan.department }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Departemen</label>
                            <input v-model="form.departemen" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Departemen penilai" />
                            <p v-if="form.errors.departemen" class="text-red-600 text-sm mt-1">{{ form.errors.departemen
                            }}</p>
                            <p v-if="!form.errors.departemen" class="text-gray-500 text-xs mt-1">Bisa diedit</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                            <input v-model="form.jabatan" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Jabatan penilai" />
                            <p v-if="form.errors.jabatan" class="text-red-600 text-sm mt-1">{{ form.errors.jabatan }}
                            </p>
                            <p v-if="!form.errors.jabatan" class="text-gray-500 text-xs mt-1">Bisa diedit</p>
                        </div>
                    </div>



                    <!-- Row 2b: Peserta Info -->
                    <div class="grid grid-cols-4 gap-4">
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Peserta</label>
                            <input v-model="form.nama_peserta" @input="searchPeserta(form.nama_peserta)"
                                @blur="closePesertaDropdown" type="text" autocomplete="off"
                                placeholder="Ketik nama peserta (bisa manual)..."
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.nama_peserta" class="text-red-600 text-sm mt-1">{{
                                form.errors.nama_peserta }}</p>
                            <p v-if="!form.errors.nama_peserta" class="text-gray-500 text-xs mt-1">
                                Bisa diketik manual atau pilih dari dropdown
                            </p>

                            <!-- Peserta Autocomplete Dropdown -->
                            <div v-if="showPesertaDropdown && pesertaSearchResults.length > 0"
                                class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                <div v-for="karyawan in pesertaSearchResults" :key="karyawan.id"
                                    @click="selectPeserta(karyawan)"
                                    class="px-4 py-3 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0">
                                    <div class="font-medium text-gray-900">{{ karyawan.nama_karyawan }}</div>
                                    <div class="text-xs text-gray-500">
                                        NIK: {{ karyawan.nik }} | {{ karyawan.jabatan }} | {{ karyawan.department }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Departemen Peserta</label>
                            <input v-model="form.departemen_peserta" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Departemen peserta" />
                            <p v-if="form.errors.departemen_peserta" class="text-red-600 text-sm mt-1">{{
                                form.errors.departemen_peserta }}</p>
                            <p v-if="!form.errors.departemen_peserta" class="text-gray-500 text-xs mt-1">Bisa diedit</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Seksi Peserta</label>
                            <input v-model="form.seksi_peserta" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Seksi peserta" />
                            <p v-if="form.errors.seksi_peserta" class="text-red-600 text-sm mt-1">{{
                                form.errors.seksi_peserta }}</p>
                            <p v-if="!form.errors.seksi_peserta" class="text-gray-500 text-xs mt-1">Bisa diedit</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan Peserta</label>
                            <input v-model="form.jabatan_peserta" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Jabatan peserta" />
                            <p v-if="form.errors.jabatan_peserta" class="text-red-600 text-sm mt-1">{{
                                form.errors.jabatan_peserta }}</p>
                            <p v-if="!form.errors.jabatan_peserta" class="text-gray-500 text-xs mt-1">Bisa diedit</p>
                        </div>
                    </div>

                    <!-- ⚠️ NOTE: Auto-fill indicator - DIPINDAH KE SINI (langsung setelah 4 inputan peserta) -->
                    <div class="mt-2 mb-3">
                        <span class="text-sm text-gray-500 italic">*Auto-fill bisa diedit</span>
                    </div>

                    <!-- Tanggal Evaluasi (full width) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Evaluasi</label>
                        <input v-model="form.tanggal" type="date"
                            class="w-56 border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        <p v-if="form.errors.tanggal" class="text-red-600 text-sm mt-1">{{ form.errors.tanggal }}</p>
                        <p class="text-gray-500 text-xs mt-1">Tanggal pelatihan yang dievaluasi</p>
                    </div>


                    <!-- Evaluation Tables Section -->
                    <div class="grid grid-cols-2 gap-6 border-t pt-6">
                        <!-- Before Training Table -->
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Keadaan sebelum mengikuti pelatihan</h4>
                            <div class="overflow-x-auto border border-gray-300 rounded">
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-gray-100 border-b">
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">No</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">Subject
                                            </th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(row, idx) in form.before_training" :key="idx" class="border-b">
                                            <td class="px-4 py-2 text-sm">{{ idx + 1 }}</td>
                                            <td class="px-4 py-2 text-sm">{{ row.subject }}</td>
                                            <td class="px-4 py-2 text-sm">
                                                <!-- Input biasa untuk 5 subject pertama -->
                                                <input v-if="idx < 5" :value="row.nilai"
                                                    @input="updateBeforeTrainingValue(idx, $event.target.value)"
                                                    type="number" step="0.01"
                                                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />

                                                <!-- Readonly untuk Nilai Rata-Rata -->
                                                <input v-else-if="idx === 5" :value="beforeAverage" type="text" readonly
                                                    class="w-full bg-gray-100 border border-gray-300 rounded px-2 py-1 text-sm font-bold text-blue-600" />

                                                <!-- Dropdown untuk Nilai Konversi -->
                                                <select v-else v-model="form.before_training[6].nilai"
                                                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    <option value="A">A (4.00 - 3.67)</option>
                                                    <option value="A-">A- (3.66 - 3.33)</option>
                                                    <option value="B+">B+ (3.32 - 3.00)</option>
                                                    <option value="B">B (2.99 - 2.67)</option>
                                                    <option value="B-">B- (2.66 - 2.33)</option>
                                                    <option value="C+">C+ (2.32 - 2.00)</option>
                                                    <option value="C">C (1.99 - 1.67)</option>
                                                    <option value="C-">C- (1.66 - 1.33)</option>
                                                    <option value="D+">D+ (1.32 - 1.00)</option>
                                                    <option value="D">D (0.99 - 0.67)</option>
                                                    <option value="E">E (0.66 - 0.00)</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- After Training Table -->
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Hasil Penilaian Pelatihan</h4>
                            <div class="overflow-x-auto border border-gray-300 rounded">
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-gray-100 border-b">
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">No</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">Subject
                                            </th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(row, idx) in form.after_training" :key="idx" class="border-b">
                                            <td class="px-4 py-2 text-sm">{{ idx + 1 }}</td>
                                            <td class="px-4 py-2 text-sm">{{ row.subject }}</td>
                                            <td class="px-4 py-2 text-sm">
                                                <!-- Input biasa untuk 5 subject pertama -->
                                                <input v-if="idx < 5" :value="row.nilai"
                                                    @input="updateAfterTrainingValue(idx, $event.target.value)"
                                                    type="number" step="0.01"
                                                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />

                                                <!-- Readonly untuk Nilai Rata-Rata -->
                                                <input v-else-if="idx === 5" :value="afterAverage" type="text" readonly
                                                    class="w-full bg-gray-100 border border-gray-300 rounded px-2 py-1 text-sm font-bold text-blue-600" />

                                                <!-- Dropdown untuk Nilai Konversi -->
                                                <select v-else v-model="form.after_training[6].nilai"
                                                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    <option value="A">A (4.00 - 3.67)</option>
                                                    <option value="A-">A- (3.66 - 3.33)</option>
                                                    <option value="B+">B+ (3.32 - 3.00)</option>
                                                    <option value="B">B (2.99 - 2.67)</option>
                                                    <option value="B-">B- (2.66 - 2.33)</option>
                                                    <option value="C+">C+ (2.32 - 2.00)</option>
                                                    <option value="C">C (1.99 - 1.67)</option>
                                                    <option value="C-">C- (1.66 - 1.33)</option>
                                                    <option value="D+">D+ (1.32 - 1.00)</option>
                                                    <option value="D">D (0.99 - 0.67)</option>
                                                    <option value="E">E (0.66 - 0.00)</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Fields -->
                    <div class="grid grid-cols-2 gap-4 border-t pt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Komentar</label>
                            <textarea v-model="form.komentar" rows="3"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            <p v-if="form.errors.komentar" class="text-red-600 text-sm mt-1">{{ form.errors.komentar }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Training Ulang (Ya /
                                Tidak)</label>
                            <select v-model="form.training_ulang"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                            <p v-if="form.errors.training_ulang" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_ulang }}</p>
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
        <div v-if="showDetailModal"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[95vh] overflow-y-auto">
                <div class="p-6 border-b border-gray-200 sticky top-0 bg-white">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Detail Training Evaluation
                    </h3>
                </div>

                <div class="p-6 space-y-4" v-if="detailData">
                    <!-- Judul Pelatihan -->
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Pelatihan</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.judul_pelatihan || '-' }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Evaluasi</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ formatDate(detailData.tanggal) }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Training Ulang</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.training_ulang || '-' }}
                            </div>
                        </div>
                    </div>

                    <!-- Penilai Info -->
                    <div class="grid grid-cols-3 gap-4 border-t pt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penilai</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.nama_penilai || '-' }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Departemen</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.departemen || '-' }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.jabatan || '-' }}
                            </div>
                        </div>
                    </div>

                    <!-- Peserta Info -->
                    <div class="grid grid-cols-4 gap-4 border-t pt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Nama Peserta</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.nama_peserta || '-' }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Departemen</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.departemen_peserta || '-' }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Seksi</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.seksi_peserta || '-' }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Jabatan</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.jabatan_peserta || '-' }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Location</label>
                            <div class="p-3 bg-gray-50 rounded border">
                                {{ detailData.peserta.lok || '-' }}
                            </div>
                        </div>
                    </div>

                    <!-- Before Training Evaluation -->
                    <div class="border-t pt-4"
                        v-if="detailData.before_training && detailData.before_training.length > 0">
                        <h4 class="font-semibold text-gray-900 mb-3">Keadaan sebelum mengikuti pelatihan</h4>
                        <table class="w-full border-collapse border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Subject</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, idx) in detailData.before_training" :key="idx" class="border-b">
                                    <td class="px-4 py-2 text-sm">{{ idx + 1 }}</td>
                                    <td class="px-4 py-2 text-sm">{{ row.subject }}</td>
                                    <td class="px-4 py-2 text-sm font-semibold">{{ row.nilai || '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- After Training Evaluation -->
                    <div class="border-t pt-4" v-if="detailData.after_training && detailData.after_training.length > 0">
                        <h4 class="font-semibold text-gray-900 mb-3">Hasil Penilaian Pelatihan</h4>
                        <table class="w-full border-collapse border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Subject</th>
                                    <th class="border border-gray-300 px-4 py-2 text-sm font-medium">Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, idx) in detailData.after_training" :key="idx" class="border-b">
                                    <td class="px-4 py-2 text-sm">{{ idx + 1 }}</td>
                                    <td class="px-4 py-2 text-sm">{{ row.subject }}</td>
                                    <td class="px-4 py-2 text-sm font-semibold">{{ row.nilai || '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Komentar -->
                    <div class="border-t pt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Komentar</label>
                        <div class="p-3 bg-gray-50 rounded border min-h-[100px]">
                            {{ detailData.komentar || '-' }}
                        </div>
                    </div>
                </div>

                <!-- Loading/No Data State -->
                <div class="p-6 text-center text-gray-500" v-else>
                    <p>No data available</p>
                </div>

                <!-- Close Button -->
                <div class="flex justify-end p-6 border-t bg-gray-50">
                    <button @click="closeDetailModal" type="button"
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm font-medium">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
