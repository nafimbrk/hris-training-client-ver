<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Header Section -->
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <h1 class="text-4xl font-bold text-gray-900">Upload File</h1>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Upload Form Section -->
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <form @submit.prevent="submitForm" class="space-y-6">
                    <!-- File Upload Area -->
                    <div class="flex flex-col items-center justify-center p-12 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 transition cursor-pointer bg-gray-50"
                        @click="$refs.fileInput.click()" @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false" @drop.prevent="handleDrop">
                        <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3v-6">
                            </path>
                        </svg>
                        <input ref="fileInput" type="file" @change="handleFileSelect" accept=".pdf,.doc,.docx"
                            class="hidden" />
                        <p class="text-gray-700 text-center mb-2">
                            <span class="font-semibold">Silahkan pilih file PDF / DOC.</span> <span
                                class="text-gray-500">*Max : 3 MB</span>
                        </p>
                        <p v-if="selectedFile" class="text-green-600 text-sm mt-2">
                            ✓ {{ selectedFile.name }}
                        </p>
                    </div>

                    <!-- Hidden File Input -->
                    <input type="file" ref="fileInput" accept=".pdf,.doc,.docx" class="hidden"
                        @change="handleFileSelect" />

                    <!-- File Button -->
                    <div class="flex justify-center">
                        <button type="button" @click="$refs.fileInput.click()"
                            class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                            Pilih File
                        </button>
                    </div>
                    <div>
                        <label for="folder" class="block text-sm font-medium text-gray-700 mb-2">
                            Folder Tujuan <span class="text-red-500">*</span>
                        </label>
                        <select id="folder" v-model="form.folder"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Folder --</option>
                            <option value="Training Program">Training Program</option>
                            <option value="Training Record">Training Record</option>
                            <option value="Training Attendance">Training Attendance</option>
                            <option value="Training Evaluation">Training Evaluation</option>
                            <option value="Training Instruction">Training Instruction</option>
                        </select>
                        <p v-if="form.errors.folder" class="text-red-600 text-sm mt-1">{{ form.errors.folder }}</p>
                    </div>

                    <!-- Error Messages -->
                    <div v-if="form.errors.file" class="text-red-600 text-sm">
                        {{ form.errors.file }}
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-center">
                        <button type="submit" :disabled="!selectedFile || form.processing"
                            class="px-8 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            {{ form.processing ? 'Uploading...' : 'Submit' }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Files Table -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <!-- Folder Icons Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                    <div v-for="(files, folder) in props.groupedFormulirs" :key="folder"
                        @click="openFolderModal(folder, files)"
                        class="flex flex-col items-center p-4 bg-white rounded-lg shadow-md hover:shadow-lg cursor-pointer transition">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-800 text-center">{{ folder || 'Tanpa Folder'
                            }}</span>
                        <span class="text-xs text-gray-500 mt-1">{{ files.length }} file</span>
                    </div>
                </div>

                <!-- No Data Message -->
                <div v-if="Object.keys(props.groupedFormulirs).length === 0" class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    <p class="mt-4 text-gray-600">Belum ada file yang diupload</p>
                </div>
            </div>
        </div>
        <!-- Folder Detail Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white">
                    <h3 class="text-lg font-bold text-gray-900">File dalam: {{ currentFolderName }}</h3>
                    <button @click="showModal = false" class="text-gray-500 hover:text-gray-700">
                        ✕
                    </button>
                </div>

                <div class="p-6">
                    <!-- Search and Filter -->
                    <div class="mb-4 flex gap-4">
                        <input v-model="fileSearch" type="text" placeholder="Cari nama file..."
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm" />
                        <select v-model="filePerPage"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="10">10 per page</option>
                            <option value="20">20 per page</option>
                            <option value="50">50 per page</option>
                            <option value="100">100 per page</option>
                        </select>
                    </div>

                    <div class="overflow-x-auto" v-if="selectedFolderFiles && selectedFolderFiles.length > 0">
                        <table class="w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">No</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nama File</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Ukuran</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Diupload Oleh</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Tanggal</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-for="(file, index) in paginatedFolderFiles" :key="file.id">
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ (fileCurrentPage - 1) * filePerPage + index + 1 }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ file.nama_file }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-600">{{ formatFileSize(file.file_size) }}
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-600">{{ file.uploaded_by }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-600">{{ formatDate(file.created_at) }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        <div class="flex gap-2">
                                            <button @click="downloadFile(file)"
                                                class="text-blue-600 hover:text-blue-900 text-xs">
                                                Download
                                            </button>
                                            <button v-if="canDelete" @click="deleteFile(file.id)"
                                                class="text-red-600 hover:text-red-900 text-xs">
                                                Hapus
                                            </button>
                                            <span v-else class="text-gray-400 text-xs cursor-not-allowed">
                                                Hapus
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="paginatedFolderFiles.length === 0">
                                    <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">
                                        {{ fileSearch ? 'Tidak ada file yang cocok dengan pencarian' : 'Tidak ada file dalam folder ini' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- No Files Message -->
                    <div v-else class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        <p class="mt-4 text-gray-600">Tidak ada file dalam folder ini</p>
                    </div>

                    <!-- Pagination -->
                    <div v-if="filteredFolderFiles && filteredFolderFiles.length > 0"
                        class="flex justify-between items-center mt-4 pt-4 border-t border-gray-200">
                        <div class="text-sm text-gray-600">
                            Showing {{ (fileCurrentPage - 1) * filePerPage + 1 }} -
                            {{ Math.min(fileCurrentPage * filePerPage, filteredFolderFiles.length) }}
                            of {{ filteredFolderFiles.length }} entries
                        </div>
                        <div class="flex gap-2" v-if="totalFilePages > 1">
                            <!-- Previous Button -->
                            <button @click="prevFilePage" :disabled="fileCurrentPage === 1"
                                class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                                ←
                            </button>

                            <!-- Page Numbers -->
                            <button v-for="page in totalFilePages" :key="page" @click="goToFilePage(page)"
                                class="px-3 py-1 border border-gray-300 rounded text-sm"
                                :class="fileCurrentPage === page ? 'bg-blue-500 text-white' : 'hover:bg-gray-100'">
                                {{ page }}
                            </button>

                            <!-- Next Button -->
                            <button @click="nextFilePage" :disabled="fileCurrentPage === totalFilePages"
                                class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                                →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';

const props = defineProps({
    formulirs: Object,
    userRole: { type: String, required: true },
    groupedFormulirs: Object, // <-- tambahkan
});

const showModal = ref(false);
const selectedFolderFiles = ref([]);
const currentFolderName = ref('');
const fileCurrentPage = ref(1);
const filePerPage = ref(20);
const fileSearch = ref('');

const openFolderModal = (folder, files) => {
    currentFolderName.value = folder || 'Tanpa Folder';
    selectedFolderFiles.value = files;
    fileCurrentPage.value = 1;
    fileSearch.value = '';
    showModal.value = true;
};

// Computed for filtered files
const filteredFolderFiles = computed(() => {
    if (!selectedFolderFiles.value) return [];
    if (!fileSearch.value) return selectedFolderFiles.value;

    const searchLower = fileSearch.value.toLowerCase();
    return selectedFolderFiles.value.filter(file =>
        file.nama_file.toLowerCase().includes(searchLower) ||
        file.uploaded_by?.toLowerCase().includes(searchLower)
    );
});

// Computed for paginated files
const paginatedFolderFiles = computed(() => {
    if (!filteredFolderFiles.value) return [];
    const start = (fileCurrentPage.value - 1) * filePerPage.value;
    const end = start + filePerPage.value;
    return filteredFolderFiles.value.slice(start, end);
});

const totalFilePages = computed(() => {
    if (!filteredFolderFiles.value) return 0;
    return Math.ceil(filteredFolderFiles.value.length / filePerPage.value);
});

const goToFilePage = (page) => {
    fileCurrentPage.value = page;
};

const prevFilePage = () => {
    if (fileCurrentPage.value > 1) {
        fileCurrentPage.value--;
    }
};

const nextFilePage = () => {
    if (fileCurrentPage.value < totalFilePages.value) {
        fileCurrentPage.value++;
    }
};

// Watch for changes to reset page
watch([fileSearch, filePerPage], () => {
    fileCurrentPage.value = 1;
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
const form = useForm({
    file: null,
    folder: '',
});

const selectedFile = ref(null);
const isDragging = ref(false);
const fileInput = ref(null);

const handleFileSelect = (event) => {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 3 * 1024 * 1024) {
            alert('Ukuran file tidak boleh lebih dari 3 MB');
            return;
        }
        if (!['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'].includes(file.type)) {
            alert('File harus berformat PDF atau DOC');
            return;
        }
        selectedFile.value = file;
        form.file = file;
    }
};

const handleDrop = (event) => {
    isDragging.value = false;
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        fileInput.value.files = files;
        handleFileSelect({ target: { files } });
    }
};

const submitForm = () => {
    if (!selectedFile.value) {
        alert('Pilih file terlebih dahulu');
        return;
    }
    if (!form.folder) {
        alert('Pilih folder tujuan terlebih dahulu');
        return;
    }

    const formData = new FormData();
    formData.append('file', selectedFile.value);
    formData.append('folder', form.folder); // <-- tambahkan ini

    form.post(route('upload-file.store'), {
        onSuccess: () => {
            selectedFile.value = null;
            form.folder = ''; // reset
            fileInput.value.value = '';
        },
    });
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const downloadFile = (formulir) => {
    window.location.href = route('upload-file.download', formulir.id);
};

const deleteFile = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus file ini?')) {
        router.delete(route('upload-file.destroy', id), {
            onSuccess: () => {
                // Refresh halaman untuk melihat perubahan terbaru
                router.visit(route('upload-file.index'));
            },
            onError: (errors) => {
                console.error('Delete error:', errors);
                alert('Gagal menghapus file. Silakan coba lagi.');
            }
        });
    }
};
</script>
