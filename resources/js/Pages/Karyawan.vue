    <script setup>
    import DashboardLayout from '@/Layouts/DashboardLayout.vue';
    import { Head, useForm, Link } from '@inertiajs/vue3';
    import { ref, computed } from 'vue';

    const props = defineProps({
        karyawan: {
            type: Object,
            default: () => ({})
        },
        departments: {
            type: Array,
            default: () => []
        },
        sekis: {
            type: Array,
            default: () => []
        },
        jabatans: {
            type: Array,
            default: () => []
        },
        lokasis: {
            type: Array,
            default: () => []
        },
        managers: {
            type: Array,
            default: () => []
        },
        filters: {
            type: Object,
            default: () => ({})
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
    const isEditing = ref(false);
    const editingId = ref(null);

    const form = useForm({
        nik: '',
        nama_karyawan: '',
        department: '',
        seksi: '',
        jabatan: '',
        lok: '',
        manager: '',
    });

    const searchForm = useForm({
        search: props.filters.search || '',
        department: props.filters.department || 'all',
        lok: props.filters.lok || 'all',
        per_page: props.filters.per_page || 10
    });

    const openModal = () => {
        isEditing.value = false;
        form.reset();
        showModal.value = true;
    };

    const openEditModal = (item) => {
        isEditing.value = true;
        editingId.value = item.id;
        form.nik = item.nik;
        form.nama_karyawan = item.nama_karyawan;
        form.department = item.department;
        form.seksi = item.seksi;
        form.jabatan = item.jabatan;
        form.lok = item.lok;
        form.manager = item.manager;
        showModal.value = true;
    };

    const closeModal = () => {
        showModal.value = false;
        form.reset();
    };

    const submit = () => {
        if (isEditing.value) {
            form.post(route('karyawan.update', editingId.value), {
                onSuccess: () => closeModal()
            });
        } else {
            form.post(route('karyawan.store'), {
                onSuccess: () => closeModal()
            });
        }
    };
const visibleLinks = computed(() => {
    const links = props.karyawan.links || [];
    const lastPage = props.karyawan.last_page || 1;
    
    return links.filter(link => {
        if (link.label === '...') {
            return true;
        }
        
        const pageNum = parseInt(link.label);
        
        if (pageNum === 1) {
            return true;
        }
        
        if (pageNum >= lastPage - 1 && pageNum <= lastPage) {
            return true;
        }
        
        if (link.active) {
            return true;
        }
        
        return false;
    });
});
    const deleteKaryawan = (id) => {
        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            form.delete(route('karyawan.destroy', id));
        }
    };

    const handleSearch = () => {
        searchForm.get(route('karyawan.index'));
    };

    const exportCSV = () => {
        // Build query parameters from current filters
        const params = new URLSearchParams();
        if (searchForm.search) params.append('search', searchForm.search);
        if (searchForm.department && searchForm.department !== 'all') {
            params.append('department', searchForm.department);
        }

        // Navigate to export endpoint with filters
        const url = `${route('karyawan.export-excel')}${params.toString() ? '?' + params.toString() : ''}`;
        window.location.href = url;
    };
</script>

    <template>

        <Head title="Karyawan" />

        <DashboardLayout>
            <div class="bg-white">
                <!-- Header -->
                <div class="flex justify-between items-center p-8 border-b-2 border-gray-900">
                    <h2 class="text-3xl font-bold text-gray-900">Karyawan</h2>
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

                        <!-- Lokasi Filter -->
                        <div class="flex items-center gap-2">
                            <select v-model="searchForm.lok" @change="handleSearch"
                                class="border border-gray-300 rounded px-3 py-2 text-sm">
                                <option value="all">All Lokasi</option>
                                <option v-for="lokasi in lokasis" :key="lokasi" :value="lokasi">
                                    {{ lokasi }}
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
                                placeholder="Search Karyawan"
                                class="flex-1 border border-gray-300 rounded px-3 py-2 text-sm" />
                        </div>

                        <!-- Buttons -->
                        <button @click="exportCSV"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z" />
                            </svg>
                            Export Excel
                        </button>
                        <button @click="openModal"
                            class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded text-sm font-medium transition">
                            + Add Karyawan
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    No</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    NIK</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Nama Karyawan</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Department</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Seksi</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Jabatan</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Lok</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Manager</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="(item, index) in karyawan.data" :key="item.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ (karyawan.current_page - 1) *
                                    karyawan.per_page + index + 1 }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ item.nik }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ item.nama_karyawan }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ item.department }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ item.seksi }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ item.jabatan }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ item.lok }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ item.manager }}</td>
                                <td class="px-6 py-4 text-sm space-x-2 flex">
                                    <button v-if="canUpdate" @click="openEditModal(item)"
                                        class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-black rounded text-xs font-medium transition">
                                        Edit
                                    </button>
                                    <button v-if="canDelete" @click="deleteKaryawan(item.id)"
                                        class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs font-medium transition">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <!-- Pagination -->
<div class="bg-white px-6 py-4 border-t border-gray-200 flex justify-between items-center">
    <div class="text-sm text-gray-600">
        {{ karyawan.from }} - {{ karyawan.to }} of {{ karyawan.total }}
    </div>
    <div class="flex gap-2 items-center">
        <!-- Previous Button -->
        <Link v-if="karyawan.prev_page_url" :href="karyawan.prev_page_url"> ← Previous </Link>
        <span v-else class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed">
            ← Previous
        </span>

        <!-- Page Numbers -->
        <template v-for="link in visibleLinks" :key="link.label">
            <Link 
                v-if="link.url && !link.label.includes('Previous') && !link.label.includes('Next')"
                :href="link.url"
                :class="link.active ? 'bg-blue-500 text-white' : 'hover:bg-gray-100'"
                class="px-3 py-1 border border-gray-300 rounded text-sm"
                v-html="link.label" 
            />
            <span 
                v-else-if="link.label === '...'" 
                class="px-2 text-gray-500"
            >...</span>
            <span 
                v-else 
                class="px-3 py-1 border border-gray-300 rounded text-sm bg-gray-100 opacity-50 cursor-not-allowed"
                v-html="link.label"
            />
        </template>

        <!-- Next Button -->
        <Link v-if="karyawan.next_page_url" :href="karyawan.next_page_url"> Next → </Link>
    </div>
</div>
            </div>

            <!-- Modal -->
<div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-auto max-h-[90vh] flex flex-col">
        
        <!-- Header (Sticky) -->
        <div class="p-6 border-b border-gray-200 sticky top-0 bg-white z-10 rounded-t-lg">
            <h3 class="text-lg font-semibold text-gray-900">
                {{ isEditing ? 'Edit Karyawan' : 'Add Karyawan' }}
            </h3>
        </div>

        <!-- Form Content (Scrollable) -->
        <form @submit.prevent="submit" class="p-6 space-y-4 overflow-y-auto flex-1">
            
            <!-- NIK -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                <input v-model="form.nik" type="text"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <p v-if="form.errors.nik" class="text-red-600 text-sm mt-1">{{ form.errors.nik }}</p>
            </div>

            <!-- Nama Karyawan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Karyawan</label>
                <input v-model="form.nama_karyawan" type="text"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <p v-if="form.errors.nama_karyawan" class="text-red-600 text-sm mt-1">{{ form.errors.nama_karyawan }}</p>
            </div>

            <!-- Department -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <input v-model="form.department" list="department-list" autocomplete="off"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Ketik atau pilih department" />
                <datalist id="department-list">
                    <option v-for="dept in departments" :key="dept" :value="dept">{{ dept }}</option>
                </datalist>
                <p v-if="form.errors.department" class="text-red-600 text-sm mt-1">{{ form.errors.department }}</p>
                <p class="text-gray-500 text-xs mt-1">Bisa diketik manual atau pilih dari dropdown</p>
            </div>

            <!-- Seksi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Seksi</label>
                <input v-model="form.seksi" list="seksi-list" autocomplete="off"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Ketik atau pilih seksi" />
                <datalist id="seksi-list">
                    <option v-for="seksi in sekis" :key="seksi" :value="seksi">{{ seksi }}</option>
                </datalist>
                <p v-if="form.errors.seksi" class="text-red-600 text-sm mt-1">{{ form.errors.seksi }}</p>
                <p class="text-gray-500 text-xs mt-1">Bisa diketik manual atau pilih dari dropdown</p>
            </div>

            <!-- Jabatan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                <input v-model="form.jabatan" list="jabatan-list" autocomplete="off"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Ketik atau pilih jabatan" />
                <datalist id="jabatan-list">
                    <option v-for="jabatan in jabatans" :key="jabatan" :value="jabatan">{{ jabatan }}</option>
                </datalist>
                <p v-if="form.errors.jabatan" class="text-red-600 text-sm mt-1">{{ form.errors.jabatan }}</p>
                <p class="text-gray-500 text-xs mt-1">Bisa diketik manual atau pilih dari dropdown</p>
            </div>

            <!-- Lok -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lok</label>
                <input v-model="form.lok" list="lok-list" autocomplete="off"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Ketik atau pilih lok" />
                <datalist id="lok-list">
                    <option v-for="lokasi in lokasis" :key="lokasi" :value="lokasi">{{ lokasi }}</option>
                </datalist>
                <p v-if="form.errors.lok" class="text-red-600 text-sm mt-1">{{ form.errors.lok }}</p>
                <p class="text-gray-500 text-xs mt-1">Bisa diketik manual atau pilih dari dropdown</p>
            </div>

            <!-- Manager -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Manager</label>
                <input v-model="form.manager" list="manager-list" autocomplete="off"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Ketik atau pilih manager" />
                <datalist id="manager-list">
                    <option v-for="manager in managers" :key="manager" :value="manager">{{ manager }}</option>
                </datalist>
                <p v-if="form.errors.manager" class="text-red-600 text-sm mt-1">{{ form.errors.manager }}</p>
                <p class="text-gray-500 text-xs mt-1">Bisa diketik manual atau pilih dari dropdown</p>
            </div>

            <!-- Action Buttons (Sticky Bottom - Opsional) -->
            <div class="flex gap-2 justify-end pt-4 border-t mt-4 sticky bottom-0 bg-white pb-0">
                <button @click="closeModal" type="button"
                    class="px-4 py-2 border border-gray-300 rounded text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" :disabled="form.processing"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium transition disabled:bg-gray-400">
                    {{ isEditing ? 'Update' : 'Add' }}
                </button>
            </div>
            
        </form>
    </div>
</div>
        </DashboardLayout>
    </template>
