<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';


const props = defineProps({
    programs: {
        type: Object,
        default: () => ({})
    },
    departments: {
        type: Array,
        default: () => []

    },
    locations: {
        type: Array,
        default: () => []
    },
    years: {
        type: Array,
        default: () => []
    },
    filters: {
        type: Object,
        default: () => ({})
    }, userRole: { type: String, required: true },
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
const isEditing = ref(false);
const editingId = ref(null);

const hasSecondTraining = ref(false);
const hasThirdTraining = ref(false);
const hasFourthTraining = ref(false);
const hasFifthTraining = ref(false);

const form = useForm({
    training_title: '',
    department: '',
    type: 'INTERNAL',
    location: '',
    training_date: '',
    training_status: 'P',
    training_date_2: '',
    training_status_2: 'P',
    training_date_3: '',
    training_status_3: 'P',
    training_date_4: '',
    training_status_4: 'P',
    training_date_5: '',
    training_status_5: 'P',
    evaluation_date: '',
    remarks: '',
    participants: [],
});

const searchForm = useForm({
    search: props.filters.search || '',
    department: props.filters.department || 'all',
    location: props.filters.location || 'all',
    year: props.filters.year || 'all',
    per_page: props.filters.per_page || 10
});

const openModal = () => {
    isEditing.value = false;
    form.reset();
    hasSecondTraining.value = false;
    hasThirdTraining.value = false;
    hasFourthTraining.value = false;
    hasFifthTraining.value = false;
    showModal.value = true;
};
const buildPageUrl = (page) => {
    const params = new URLSearchParams();

    if (searchForm.search) params.set('search', searchForm.search);
    if (searchForm.department && searchForm.department !== 'all') params.set('department', searchForm.department);
    if (searchForm.location && searchForm.location !== 'all') params.set('location', searchForm.location);
    if (searchForm.year && searchForm.year !== 'all') params.set('year', searchForm.year);
    if (searchForm.per_page && searchForm.per_page !== 10) params.set('per_page', searchForm.per_page);
    params.set('page', page);

    return programs.value.path + '?' + params.toString();
};
const openEditModal = (item) => {
    isEditing.value = true;
    editingId.value = item.id;
    form.training_title = item.training_title;
    form.department = item.department;
    form.type = item.type;
    form.location = item.location;

    // Format dates to YYYY-MM-DD for date input
    form.training_date = item.training_date ? new Date(item.training_date).toISOString().split('T')[0] : '';
    form.training_status = item.training_status || 'P';
    form.training_date_2 = item.training_date_2 ? new Date(item.training_date_2).toISOString().split('T')[0] : '';
    form.training_status_2 = item.training_status_2 || 'P';
    form.training_date_3 = item.training_date_3 ? new Date(item.training_date_3).toISOString().split('T')[0] : '';
    form.training_status_3 = item.training_status_3 || 'P';
    form.training_date_4 = item.training_date_4 ? new Date(item.training_date_4).toISOString().split('T')[0] : '';
    form.training_status_4 = item.training_status_4 || 'P';
    form.training_date_5 = item.training_date_5 ? new Date(item.training_date_5).toISOString().split('T')[0] : '';
    form.training_status_5 = item.training_status_5 || 'P';
    form.evaluation_date = item.evaluation_date ? new Date(item.evaluation_date).toISOString().split('T')[0] : '';
    form.remarks = item.remarks;
    form.participants = item.participants || [];
    hasSecondTraining.value = !!item.training_date_2;
    hasThirdTraining.value = !!item.training_date_3;
    hasFourthTraining.value = !!item.training_date_4;
    hasFifthTraining.value = !!item.training_date_5;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
    hasSecondTraining.value = false;
    hasThirdTraining.value = false;
    hasFourthTraining.value = false;
    hasFifthTraining.value = false;
};

const submit = () => {
    if (isEditing.value) {
        form.post(route('training-program.update', editingId.value), {
            onSuccess: () => closeModal()
        });
    } else {
        form.post(route('training-program.store'), {
            onSuccess: () => closeModal()
        });
    }
};

const deleteProgram = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        form.delete(route('training-program.destroy', id));
    }
};

const handleSearch = () => {
    searchForm.get(route('training-program.index'));
};
// Tambahkan di dalam <script setup>
const visibleLinks = computed(() => {
    const links = props.programs.links || [];
    const lastPage = props.programs.last_page || 1;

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
const exportPDF = () => {
    // Get current URL parameters (filters)
    const params = new URLSearchParams(window.location.search);

    // Build query string from current filters
    const queryParams = {};
    if (searchForm.search) queryParams.search = searchForm.search;
    if (searchForm.department && searchForm.department !== 'all') queryParams.department = searchForm.department;
    if (searchForm.year && searchForm.year !== 'all') queryParams.year = searchForm.year;

    // Add query parameters to URL
    const queryString = Object.keys(queryParams).length > 0
        ? '?' + new URLSearchParams(queryParams).toString()
        : '';

    // Open PDF in new tab
    window.open(route('training-program.export-pdf') + queryString, '_blank');
};

const exportExcel = () => {
    // Get current URL parameters (filters)
    const params = new URLSearchParams(window.location.search);

    // Build query string from current filters
    const queryParams = {};
    if (searchForm.search) queryParams.search = searchForm.search;
    if (searchForm.department && searchForm.department !== 'all') queryParams.department = searchForm.department;
    if (searchForm.year && searchForm.year !== 'all') queryParams.year = searchForm.year;

    // Add query parameters to URL
    const queryString = Object.keys(queryParams).length > 0
        ? '?' + new URLSearchParams(queryParams).toString()
        : '';

    // Open Excel in new tab
    window.open(route('training-program.export-excel') + queryString, '_blank');
};

const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
};


// Tambahkan ref untuk toggle dropdown
const deptOpen = ref(false);

// Fungsi pilih department
const selectDepartment = (value) => {
    form.department = value;
    deptOpen.value = false; // Tutup dropdown setelah pilih
};

// Tutup dropdown jika klik di luar area (opsional tapi recommended)
const handleClickOutside = (event) => {
    if (deptOpen.value && !event.target.closest('.relative')) {
        deptOpen.value = false;
    }
};

// Pasang event listener (hanya jika di client-side)
onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>

    <Head title="Training Program" />

    <DashboardLayout>
        <div class="bg-white">
            <!-- Header -->
            <div class="flex justify-between items-center p-8 border-b-2 border-gray-900">
                <h2 class="text-3xl font-bold text-gray-900">Training Program</h2>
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

                    <!-- Department Filter -->
                    <div class="flex items-center gap-2">
                        <select v-model="searchForm.department" @change="handleSearch"
                            class="border border-gray-300 rounded px-3 py-2 text-sm">
                            <option value="all">All Department</option>
                            <option v-for="dept in departments" :key="dept" :value="dept">
                                {{ dept }}
                            </option>
                        </select>
                    </div>

                    <!-- Location Filter -->
                    <div class="flex items-center gap-2">
                        <select v-model="searchForm.location" @change="handleSearch"
                            class="border border-gray-300 rounded px-3 py-2 text-sm">
                            <option value="all">All Location</option>
                            <option v-for="loc in locations" :key="loc" :value="loc">
                                {{ loc }}
                            </option>
                        </select>
                    </div>

                    <!-- Year Filter -->
                    <div class="flex items-center gap-2">
                        <select v-model="searchForm.year" @change="handleSearch"
                            class="border border-gray-300 rounded px-3 py-2 text-sm">
                            <option value="all">All Year</option>
                            <option v-for="year in years || []" :key="year" :value="year">
                                {{ year }}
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
                            placeholder="Search Program"
                            class="flex-1 border border-gray-300 rounded px-3 py-2 text-sm" />
                    </div>

                    <!-- Buttons -->
                    <button @click="exportPDF"
                        :title="`Export data for ${searchForm.year !== 'all' ? searchForm.year : 'current year'}`"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z" />
                        </svg>
                        Export PDF
                    </button>
                    <button @click="exportExcel"
                        :title="`Export data for ${searchForm.year !== 'all' ? searchForm.year : 'current year'}`"
                        class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded text-sm font-medium transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M14 2H6a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2zM6 4h5v8l-2.5-1.5L6 12V4z" />
                        </svg>
                        Export Excel
                    </button>
                    <button @click="openModal"
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm font-medium transition">
                        + Add Program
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
                            <th
                                class="px-6 py-3 w-[420px] text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Training Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Department</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Type (INT/EKS)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Location</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Training Dates & Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Evaluation Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Remarks</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="(item, index) in programs.data" :key="item.id" class="hover:bg-gray-50">

                            <!-- ✅ Ganti menjadi -->
                            <td class="px-6 py-4 text-sm text-gray-900 w-[100px]">
                                {{ item.row_number ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 w-[420px]">{{ item.training_title }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.department }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.type }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.location }}</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="space-y-2">
                                    <!-- Training 1 -->
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-900">{{ formatDate(item.training_date) }}</span>
                                        <span class="px-2 py-0.5 text-xs font-medium rounded" :class="{
                                            'bg-blue-100 text-blue-800': item.training_status === 'P',
                                            'bg-green-100 text-green-800': item.training_status === 'A',
                                            'bg-yellow-100 text-yellow-800': item.training_status === 'R'
                                        }">
                                            {{ item.training_status || 'P' }}
                                        </span>
                                    </div>
                                    <!-- Training 2 (if exists) -->
                                    <div v-if="item.training_date_2" class="flex items-center gap-2">
                                        <span class="text-gray-900">{{ formatDate(item.training_date_2) }}</span>
                                        <span class="px-2 py-0.5 text-xs font-medium rounded" :class="{
                                            'bg-blue-100 text-blue-800': item.training_status_2 === 'P',
                                            'bg-green-100 text-green-800': item.training_status_2 === 'A',
                                            'bg-yellow-100 text-yellow-800': item.training_status_2 === 'R'
                                        }">
                                            {{ item.training_status_2 || 'P' }}
                                        </span>
                                    </div>
                                    <!-- Training 3 (if exists) -->
                                    <div v-if="item.training_date_3" class="flex items-center gap-2">
                                        <span class="text-gray-900">{{ formatDate(item.training_date_3) }}</span>
                                        <span class="px-2 py-0.5 text-xs font-medium rounded" :class="{
                                            'bg-blue-100 text-blue-800': item.training_status_3 === 'P',
                                            'bg-green-100 text-green-800': item.training_status_3 === 'A',
                                            'bg-yellow-100 text-yellow-800': item.training_status_3 === 'R'
                                        }">
                                            {{ item.training_status_3 || 'P' }}
                                        </span>
                                    </div>
                                    <!-- Training 4 (if exists) -->
                                    <div v-if="item.training_date_4" class="flex items-center gap-2">
                                        <span class="text-gray-900">{{ formatDate(item.training_date_4) }}</span>
                                        <span class="px-2 py-0.5 text-xs font-medium rounded" :class="{
                                            'bg-blue-100 text-blue-800': item.training_status_4 === 'P',
                                            'bg-green-100 text-green-800': item.training_status_4 === 'A',
                                            'bg-yellow-100 text-yellow-800': item.training_status_4 === 'R'
                                        }">
                                            {{ item.training_status_4 || 'P' }}
                                        </span>
                                    </div>
                                    <!-- Training 5 (if exists) -->
                                    <div v-if="item.training_date_5" class="flex items-center gap-2">
                                        <span class="text-gray-900">{{ formatDate(item.training_date_5) }}</span>
                                        <span class="px-2 py-0.5 text-xs font-medium rounded" :class="{
                                            'bg-blue-100 text-blue-800': item.training_status_5 === 'P',
                                            'bg-green-100 text-green-800': item.training_status_5 === 'A',
                                            'bg-yellow-100 text-yellow-800': item.training_status_5 === 'R'
                                        }">
                                            {{ item.training_status_5 || 'P' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ item.evaluation_date ? formatDate(item.evaluation_date) : '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.remarks }}</td>
                            <td class="px-6 py-4 text-sm space-x-2 flex">
                                <button v-if="canUpdate" @click="openEditModal(item)"
                                    class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-black rounded text-xs font-medium transition">
                                    Edit
                                </button>
                                <button v-if="canDelete" @click="deleteProgram(item.id)"
                                    class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs font-medium transition">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-white px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    {{ programs.from }} - {{ programs.to }} of {{ programs.total }}
                </div>
                <div class="flex gap-2 items-center">
                    <!-- Previous Button -->
                    <Link v-if="programs.prev_page_url" :href="programs.prev_page_url"> ← Previous </Link>
                    <span v-else
                        class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
                        ← Previous
                    </span>

                    <!-- Page Numbers -->
                    <!-- Ganti programs.links dengan visibleLinks -->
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
                    <Link v-if="programs.next_page_url" :href="programs.next_page_url"> Next → </Link>

                </div>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-6 border-b border-gray-200 sticky top-0 bg-white">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ isEditing ? 'Edit Training Program' : 'Tambah Training Program' }}
                    </h3>
                </div>

                <form @submit.prevent="submit" class="p-6 space-y-4">
                    <!-- Row 1 -->
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Training Title</label>
                            <textarea v-model="form.training_title" rows="3"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">
                    </textarea>
                            <p v-if="form.errors.training_title" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_title }}</p>
                        </div>
                        <div class="relative w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>

                            <!-- Trigger Button (Tampil seperti select) -->
                            <button type="button" @click="deptOpen = !deptOpen"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm text-left bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span :class="{ 'text-gray-400': !form.department }">
                                    {{ form.department || 'Pilih Department' }}
                                </span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Options (Scrollable) -->
                            <div v-if="deptOpen"
                                class="absolute z-20 w-full mt-1 bg-white border border-gray-300 rounded shadow-lg max-h-60 overflow-y-auto">
                                <!-- Option: All -->
                                <div @click="selectDepartment('all')"
                                    class="px-3 py-2 text-sm hover:bg-blue-50 cursor-pointer"
                                    :class="{ 'bg-blue-100 text-blue-800 font-medium': form.department === 'all' }">
                                    All Department
                                </div>

                                <!-- Options: Loop Departments -->
                                <div v-for="dept in departments" :key="dept" @click="selectDepartment(dept)"
                                    class="px-3 py-2 text-sm hover:bg-blue-50 cursor-pointer"
                                    :class="{ 'bg-blue-100 text-blue-800 font-medium': form.department === dept }">
                                    {{ dept }}
                                </div>
                            </div>

                            <p v-if="form.errors.department" class="text-red-600 text-sm mt-1">
                                {{ form.errors.department }}
                            </p>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                            <select v-model="form.type"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="INTERNAL">INTERNAL</option>
                                <option value="EKSTERNAL">EKSTERNAL</option>
                            </select>
                            <p v-if="form.errors.type" class="text-red-600 text-sm mt-1">{{ form.errors.type }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                            <input v-model="form.location" type="text"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.location" class="text-red-600 text-sm mt-1">{{ form.errors.location }}
                            </p>
                        </div>
                    </div>

                    <!-- Row 3: Training Date & Status -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Training Date</label>
                            <input v-model="form.training_date" type="date"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.training_date" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_date }}</p>
                            <p v-if="!form.errors.training_date" class="text-gray-500 text-xs mt-1">
                                Tanggal training (bisa memilih tahun berapapun)
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Training</label>
                            <select v-model="form.training_status"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="P">P - Planned</option>
                                <option value="A">A - Actual</option>
                                <option value="R">R - Reschedule</option>
                            </select>
                            <p v-if="form.errors.training_status" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_status }}</p>
                        </div>
                    </div>

                    <!-- Add Second Training Link -->
                    <div class="mt-2">
                        <button type="button" @click="hasSecondTraining = !hasSecondTraining"
                            class="text-gray-400 text-xs hover:text-gray-600 transition italic">
                            {{ hasSecondTraining ? '−' : '+' }} Ingin menambahkan status training?
                        </button>
                    </div>

                    <!-- Row 4: Second Training Date & Status (Conditional) -->
                    <div v-if="hasSecondTraining"
                        class="grid grid-cols-2 gap-4 mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Training Date (2)</label>
                            <input v-model="form.training_date_2" type="date"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.training_date_2" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_date_2 }}</p>
                            <p v-if="!form.errors.training_date_2" class="text-gray-500 text-xs mt-1">
                                Tanggal training ke-2 (bisa memilih tahun berapapun)
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Training (2)</label>
                            <select v-model="form.training_status_2"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="P">P - Planned</option>
                                <option value="A">A - Actual</option>
                                <option value="R">R - Reschedule</option>
                            </select>
                            <p v-if="form.errors.training_status_2" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_status_2 }}</p>
                        </div>
                    </div>

                    <!-- Add Third Training Link -->
                    <div v-if="hasSecondTraining" class="mt-2">
                        <button type="button" @click="hasThirdTraining = !hasThirdTraining"
                            class="text-gray-400 text-xs hover:text-gray-600 transition italic">
                            {{ hasThirdTraining ? '−' : '+' }} Ingin menambahkan status training lagi?
                        </button>
                    </div>

                    <!-- Row 4.5: Third Training Date & Status (Conditional) -->
                    <div v-if="hasThirdTraining"
                        class="grid grid-cols-2 gap-4 mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Training Date (3)</label>
                            <input v-model="form.training_date_3" type="date"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.training_date_3" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_date_3 }}</p>
                            <p v-if="!form.errors.training_date_3" class="text-gray-500 text-xs mt-1">
                                Tanggal training ke-3 (bisa memilih tahun berapapun)
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Training (3)</label>
                            <select v-model="form.training_status_3"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="P">P - Planned</option>
                                <option value="A">A - Actual</option>
                                <option value="R">R - Reschedule</option>
                            </select>
                            <p v-if="form.errors.training_status_3" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_status_3 }}</p>
                        </div>
                    </div>

                    <!-- Add Fourth Training Link -->
                    <div v-if="hasThirdTraining" class="mt-2">
                        <button type="button" @click="hasFourthTraining = !hasFourthTraining"
                            class="text-gray-400 text-xs hover:text-gray-600 transition italic">
                            {{ hasFourthTraining ? '−' : '+' }} Ingin menambahkan status training lagi?
                        </button>
                    </div>

                    <!-- Row 4.75: Fourth Training Date & Status (Conditional) -->
                    <div v-if="hasFourthTraining"
                        class="grid grid-cols-2 gap-4 mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Training Date (4)</label>
                            <input v-model="form.training_date_4" type="date"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.training_date_4" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_date_4 }}</p>
                            <p v-if="!form.errors.training_date_4" class="text-gray-500 text-xs mt-1">
                                Tanggal training ke-4 (bisa memilih tahun berapapun)
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Training (4)</label>
                            <select v-model="form.training_status_4"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="P">P - Planned</option>
                                <option value="A">A - Actual</option>
                                <option value="R">R - Reschedule</option>
                            </select>
                            <p v-if="form.errors.training_status_4" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_status_4 }}</p>
                        </div>
                    </div>

                    <!-- Add Fifth Training Link -->
                    <div v-if="hasFourthTraining" class="mt-2">
                        <button type="button" @click="hasFifthTraining = !hasFifthTraining"
                            class="text-gray-400 text-xs hover:text-gray-600 transition italic">
                            {{ hasFifthTraining ? '−' : '+' }} Ingin menambahkan status training lagi?
                        </button>
                    </div>

                    <!-- Row 4.875: Fifth Training Date & Status (Conditional) -->
                    <div v-if="hasFifthTraining"
                        class="grid grid-cols-2 gap-4 mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Training Date (5)</label>
                            <input v-model="form.training_date_5" type="date"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.training_date_5" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_date_5 }}</p>
                            <p v-if="!form.errors.training_date_5" class="text-gray-500 text-xs mt-1">
                                Tanggal training ke-5 (bisa memilih tahun berapapun)
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Training (5)</label>
                            <select v-model="form.training_status_5"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="P">P - Planned</option>
                                <option value="A">A - Actual</option>
                                <option value="R">R - Reschedule</option>
                            </select>
                            <p v-if="form.errors.training_status_5" class="text-red-600 text-sm mt-1">{{
                                form.errors.training_status_5 }}</p>
                        </div>
                    </div>

                    <!-- Row 5: Evaluation Date (Standalone) -->
                    <div class="grid grid-cols-1 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Evaluation Date</label>
                            <input v-model="form.evaluation_date" type="date"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.evaluation_date" class="text-red-600 text-sm mt-1">{{
                                form.errors.evaluation_date }}</p>
                            <p v-if="!form.errors.evaluation_date" class="text-gray-500 text-xs mt-1">
                                Tanggal evaluasi (bisa memilih tahun berapapun)
                            </p>
                        </div>
                    </div>

                    <!-- Row 6: Remarks -->
                    <div class="grid grid-cols-1 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                            <textarea v-model="form.remarks" rows="3"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            <p v-if="form.errors.remarks" class="text-red-600 text-sm mt-1">{{ form.errors.remarks }}
                            </p>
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
    </DashboardLayout>
</template>
