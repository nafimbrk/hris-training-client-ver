<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    auditTrails: Object,
    filters: Object,
    modelTypes: Array,
});

const search = ref(props.filters.search || '');
const action = ref(props.filters.action || '');
const modelType = ref(props.filters.model_type || '');
const startDate = ref(props.filters.start_date || '');
const endDate = ref(props.filters.end_date || '');
const perPage = ref(props.filters.per_page || 20);
const showDetailModal = ref(false);
const selectedAudit = ref(null);

// Get action badge color
const getActionBadgeClass = (action) => {
    switch (action) {
        case 'created':
            return 'bg-green-100 text-green-800';
        case 'updated':
            return 'bg-blue-100 text-blue-800';
        case 'deleted':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

// Format date
const formatDate = (date) => {
    if (!date) return '-';
    const d = new Date(date);
    return d.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

// Get changed fields for detail view
const getChangedFields = (audit) => {
    if (audit.action === 'created') {
        return audit.new_values ? Object.keys(audit.new_values) : [];
    }
    if (audit.action === 'deleted') {
        return audit.old_values ? Object.keys(audit.old_values) : [];
    }
    if (audit.action === 'updated') {
        const oldKeys = audit.old_values ? Object.keys(audit.old_values) : [];
        const newKeys = audit.new_values ? Object.keys(audit.new_values) : [];
        return [...new Set([...oldKeys, ...newKeys])];
    }
    return [];
};

// View detail
const viewDetail = (audit) => {
    selectedAudit.value = audit;
    showDetailModal.value = true;
};

// Apply filters
const applyFilters = () => {
    router.get(route('audit-trail.index'), {
        search: search.value,
        action: action.value,
        model_type: modelType.value,
        start_date: startDate.value,
        end_date: endDate.value,
        per_page: perPage.value,
    }, {
        preserveState: true,
    });
};

// Reset filters
const resetFilters = () => {
    search.value = '';
    action.value = '';
    modelType.value = '';
    startDate.value = '';
    endDate.value = '';
    perPage.value = 20;
    applyFilters();
};

// Change per page
const changePerPage = () => {
    applyFilters();
};

// Watch for changes and auto-apply after debounce
let debounceTimeout;
watch([search, action, modelType, startDate, endDate], () => {
    clearTimeout(debounceTimeout);
    debounceTimeout = setTimeout(() => {
        applyFilters();
    }, 500);
});
</script>

<template>
    <Head title="Audit Trail" />

    <DashboardLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Audit Trail</h1>
                    <p class="text-sm text-gray-600 mt-1">Riwayat aktivitas dan perubahan data</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex flex-wrap gap-4 items-end mb-4">
                    <!-- Show entries -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-medium text-gray-700">Show</label>
                        <select v-model="perPage" @change="changePerPage"
                            class="border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Cari deskripsi..."
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        />
                    </div>

                    <!-- Action Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Aksi</label>
                        <select
                            v-model="action"
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        >
                            <option value="">Semua</option>
                            <option value="created">Created</option>
                            <option value="updated">Updated</option>
                            <option value="deleted">Deleted</option>
                        </select>
                    </div>

                    <!-- Model Type Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Model</label>
                        <select
                            v-model="modelType"
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        >
                            <option value="">Semua</option>
                            <option v-for="type in modelTypes" :key="type.value" :value="type.value">
                                {{ type.label }}
                            </option>
                        </select>
                    </div>

                    <!-- Start Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                        <input
                            v-model="startDate"
                            type="date"
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        />
                        <p class="text-gray-500 text-xs mt-1">Filter dari tanggal (bisa tahun berapapun)</p>
                    </div>

                    <!-- End Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                        <input
                            v-model="endDate"
                            type="date"
                            class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        />
                        <p class="text-gray-500 text-xs mt-1">Filter sampai tanggal (bisa tahun berapapun)</p>
                    </div>
                </div>

                <!-- Reset Button -->
                <div class="mt-4 flex justify-end">
                    <button
                        @click="resetFilters"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded text-sm font-medium transition"
                    >
                        Reset Filter
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    User
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Model
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Item
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Deskripsi
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-if="auditTrails.data.length === 0">
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Tidak ada data audit trail
                                </td>
                            </tr>
                            <tr v-for="audit in auditTrails.data" :key="audit.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ formatDate(audit.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ audit.user?.name || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="['px-2 py-1 text-xs font-medium rounded-full', getActionBadgeClass(audit.action)]">
                                        {{ audit.action.toUpperCase() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ audit.model_name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                                    {{ audit.item_description }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-md truncate">
                                    {{ audit.description || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button
                                        @click="viewDetail(audit)"
                                        class="text-blue-600 hover:text-blue-900 font-medium"
                                    >
                                        Lihat Detail
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="auditTrails.data.length > 0" class="bg-white px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                    <div class="text-sm text-gray-600">
                        {{ auditTrails.from }} - {{ auditTrails.to }} of {{ auditTrails.total }}
                    </div>
                    <div class="flex gap-2 items-center">
                        <!-- Previous Button -->
                        <Link v-if="auditTrails.prev_page_url" :href="auditTrails.prev_page_url"
                            class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100">
                            ← Previous
                        </Link>
                        <span v-else class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
                            ← Previous
                        </span>

                        <!-- Page Numbers -->
                        <template v-for="page in auditTrails.last_page" :key="page">
                            <!-- Show first page, last page, and pages around current -->
                            <Link v-if="page === 1 || page === auditTrails.last_page || Math.abs(page - auditTrails.current_page) <= 1"
                                :href="page === auditTrails.current_page ? '#' : auditTrails.path + '?page=' + page"
                                class="px-3 py-1 border border-gray-300 rounded text-sm"
                                :class="page === auditTrails.current_page ? 'bg-blue-500 text-white' : 'hover:bg-gray-100'">
                                {{ page }}
                            </Link>
                            <!-- Show ellipsis -->
                            <span v-else-if="page === 2 || page === auditTrails.last_page - 1" class="px-2 text-gray-500">
                                ...
                            </span>
                        </template>

                        <!-- Next Button -->
                        <Link v-if="auditTrails.next_page_url" :href="auditTrails.next_page_url"
                            class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100">
                            → Next
                        </Link>
                        <span v-else class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
                            → Next
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Modal -->
        <div v-if="showDetailModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showDetailModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Detail Audit Trail
                                </h3>
                                <div class="mt-4 space-y-4">
                                    <!-- Info -->
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <span class="font-medium text-gray-700">Tanggal:</span>
                                            <span class="text-gray-900 ml-2">{{ formatDate(selectedAudit?.created_at) }}</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-700">User:</span>
                                            <span class="text-gray-900 ml-2">{{ selectedAudit?.user?.name || '-' }}</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-700">Aksi:</span>
                                            <span :class="['ml-2 px-2 py-1 text-xs font-medium rounded-full', getActionBadgeClass(selectedAudit?.action)]">
                                                {{ selectedAudit?.action?.toUpperCase() }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-700">Model:</span>
                                            <span class="text-gray-900 ml-2">{{ selectedAudit?.model_name }}</span>
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div v-if="selectedAudit?.description">
                                        <span class="font-medium text-gray-700 text-sm">Deskripsi:</span>
                                        <p class="text-gray-900 text-sm mt-1">{{ selectedAudit.description }}</p>
                                    </div>

                                    <!-- IP & User Agent -->
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <span class="font-medium text-gray-700">IP Address:</span>
                                            <span class="text-gray-900 ml-2">{{ selectedAudit?.ip_address || '-' }}</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-700">Model ID:</span>
                                            <span class="text-gray-900 ml-2">{{ selectedAudit?.model_id }}</span>
                                        </div>
                                    </div>

                                    <!-- Changes -->
                                    <div v-if="selectedAudit && (selectedAudit.old_values || selectedAudit.new_values)" class="border-t pt-4">
                                        <h4 class="font-medium text-gray-900 text-sm mb-3">Perubahan Data:</h4>
                                        <div class="space-y-2 max-h-60 overflow-y-auto">
                                            <div v-for="field in getChangedFields(selectedAudit)" :key="field" class="border-b pb-2">
                                                <div class="text-xs font-medium text-gray-700 mb-1">
                                                    {{ field.replace(/_/g, ' ').toUpperCase() }}
                                                </div>
                                                <div class="grid grid-cols-2 gap-2 text-xs">
                                                    <div v-if="selectedAudit.old_values && selectedAudit.old_values[field] !== undefined">
                                                        <span class="text-red-600">Lama:</span>
                                                        <span class="text-gray-900 ml-1">{{ selectedAudit.old_values[field] ?? '-' }}</span>
                                                    </div>
                                                    <div v-if="selectedAudit.new_values && selectedAudit.new_values[field] !== undefined">
                                                        <span class="text-green-600">Baru:</span>
                                                        <span class="text-gray-900 ml-1">{{ selectedAudit.new_values[field] ?? '-' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button
                            type="button"
                            @click="showDetailModal = false"
                            class="w-full inline-flex justify-center rounded border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
