<template>
   <DashboardLayout>
     <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Upload File Per Karyawan</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div 
                v-for="(name, key) in categories" 
                :key="key"
                class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition border-l-4 border-indigo-500"
            >
                <h3 class="text-lg font-semibold">{{ name }}</h3>
                <p class="text-sm text-gray-500 mt-2">Upload file untuk kategori ini</p>
                
                <!-- 2 Tombol: Upload & Lihat File -->
                <div class="mt-4 flex gap-2">
                    <Link 
                        :href="route('upload-file.category', key)"
                        class="flex-1 bg-indigo-600 text-white text-center px-4 py-2 rounded hover:bg-indigo-700 text-sm"
                    >
                        Upload
                    </Link>
                    <Link 
                        :href="route('upload-file.files', key)"
                        class="flex-1 bg-gray-100 text-gray-700 text-center px-4 py-2 rounded hover:bg-gray-200 text-sm"
                    >
                        Lihat File
                    </Link>
                </div>
            </div>
        </div>
    </div>
   </DashboardLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ categories: Object });
</script>