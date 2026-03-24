<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';

const props = defineProps({
    indicators: {
        type: Object,
        default: () => ({})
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

const form = useForm({
    tanggal_dari: '',
    tanggal_sampai: '',
    aktual: '',
    plan: '',
    hasil: '',
});

const searchForm = useForm({
    search: props.filters.search || '',
    year: props.filters.year || 'all',
    per_page: props.filters.per_page || 10
});

// Watcher untuk menghitung hasil otomatis
watch([() => form.aktual, () => form.plan], ([aktual, plan]) => {
    if (aktual && plan && plan !== 0) {
        const hasil = (parseInt(aktual) / parseInt(plan)) * 100;
        form.hasil = hasil.toFixed(2);
    }
});

const openModal = () => {
    isEditing.value = false;
    form.reset();
    showModal.value = true;
};

const openEditModal = (item) => {
    isEditing.value = true;
    editingId.value = item.id;
    form.tanggal_dari = item.tanggal_dari;
    form.tanggal_sampai = item.tanggal_sampai;
    form.aktual = item.aktual;
    form.plan = item.plan;
    form.hasil = item.hasil;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

const submit = () => {
    if (isEditing.value) {
        form.post(route('key-performance-indicator.update', editingId.value), {
            onSuccess: () => closeModal()
        });
    } else {
        form.post(route('key-performance-indicator.store'), {
            onSuccess: () => closeModal()
        });
    }
};

const deleteIndicator = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        form.delete(route('key-performance-indicator.destroy', id));
    }
};

const handleSearch = () => {
    searchForm.get(route('key-performance-indicator.index'));
};

const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
};

const getPeriode = (item) => {
    return `${formatDate(item.tanggal_dari)} - ${formatDate(item.tanggal_sampai)}`;
};

const exportPDF = () => {
    // Build query string from current filters
    const queryParams = {};
    if (searchForm.search) queryParams.search = searchForm.search;
    if (searchForm.year && searchForm.year !== 'all') queryParams.year = searchForm.year;

    // Add query parameters to URL
    const queryString = Object.keys(queryParams).length > 0
        ? '?' + new URLSearchParams(queryParams).toString()
        : '';

    // Open PDF in new tab
    window.open(route('key-performance-indicator.export-pdf') + queryString, '_blank');
};

const exportExcel = () => {
    // Build query string from current filters
    const queryParams = {};
    if (searchForm.search) queryParams.search = searchForm.search;
    if (searchForm.year && searchForm.year !== 'all') queryParams.year = searchForm.year;

    // Add query parameters to URL
    const queryString = Object.keys(queryParams).length > 0
        ? '?' + new URLSearchParams(queryParams).toString()
        : '';

    // Open Excel in new tab
    window.open(route('key-performance-indicator.export-excel') + queryString, '_blank');
};
</script>

<template>

    <Head title="Key Performance Indicator" />

    <DashboardLayout>
        <div class="bg-white">
            <!-- Header -->
            <div class="flex justify-between items-center p-8 border-b-2 border-gray-900">
                <h2 class="text-3xl font-bold text-gray-900">Key Performance Indikator</h2>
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
                            placeholder="Search Bulan"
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
                        + Add Data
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
                                Periode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Aktual</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Plan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Hasil</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="(item, index) in indicators.data" :key="item.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">{{ (indicators.current_page - 1) *
                                indicators.per_page + index + 1 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ getPeriode(item) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.aktual }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.plan }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ item.hasil }}</td>
                            <td class="px-6 py-4 text-sm space-x-1 flex">
                                <button v-if="canUpdate" @click="openEditModal(item)"
                                    class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-black rounded text-xs font-medium transition">
                                    Edit
                                </button>
                                <button v-if="canDelete" @click="deleteIndicator(item.id)"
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
                    {{ indicators.from }} - {{ indicators.to }} of {{ indicators.total }}
                </div>
                <div v-if="indicators.links" class="flex gap-1">
                    <Link
                        v-for="(link, index) in indicators.links"
                        :key="index"
                        :href="link.url || '#'"
                        v-html="link.label"
                        :class="[
                            'px-3 py-1 text-sm rounded',
                            link.active ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300',
                            !link.url ? 'cursor-not-allowed opacity-50 pointer-events-none' : ''
                        ]"
                    />
                </div>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
                <div class="p-6 border-b border-gray-200 sticky top-0 bg-white">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ isEditing ? 'Edit Key Performance Indikator' : 'Tambah Key Performance Indikator' }}
                    </h3>
                </div>

                <form @submit.prevent="submit" class="p-6 space-y-4">
                    <!-- Row 1 - Dates -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Dari</label>
                            <input v-model="form.tanggal_dari" type="date"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.tanggal_dari" class="text-red-600 text-sm mt-1">{{
                                form.errors.tanggal_dari }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Sampai</label>
                            <input v-model="form.tanggal_sampai" type="date"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <p v-if="form.errors.tanggal_sampai" class="text-red-600 text-sm mt-1">{{
                                form.errors.tanggal_sampai }}</p>
                        </div>
                    </div>

                    <!-- Row 2 - Aktual -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Aktual</label>
                        <input v-model="form.aktual" type="number"
                            class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        <p v-if="form.errors.aktual" class="text-red-600 text-sm mt-1">{{ form.errors.aktual }}</p>
                    </div>

                    <!-- Row 3 - Plan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Plan</label>
                        <input v-model="form.plan" type="number"
                            class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        <p v-if="form.errors.plan" class="text-red-600 text-sm mt-1">{{ form.errors.plan }}</p>
                    </div>

                    <!-- Row 4 - Hasil -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hasil (Otomatis)</label>
                        <div class="flex items-center gap-2">
                            <input v-model="form.hasil" type="text" placeholder="0.00" disabled
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-100 cursor-not-allowed" />
                            <span class="text-sm font-medium text-gray-700">%</span>
                        </div>
                        <p v-if="form.errors.hasil" class="text-red-600 text-sm mt-1">{{ form.errors.hasil }}</p>
                        <p class="text-xs text-gray-500 mt-1">Rumus: (Aktual / Plan) × 100</p>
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
