<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const showingNavigationDropdown = ref(false);

const menuItems = [
    { 
        icon: 'fas fa-users', 
        bgColor: 'bg-blue-500',
        label: 'Karyawan', 
        route: 'karyawan.index' 
    },
    {
        icon: 'fas fa-graduation-cap',
        bgColor: 'bg-emerald-500',
        label: 'Training Program',
        route: 'training-program.index',
        hasDropdown: true,
        submenu: [
            { 
                icon: 'fas fa-clipboard-list', 
                bgColor: 'bg-emerald-600',
                label: 'Training Instruction', 
                route: 'training-instruction.index' 
            },
            { 
                icon: 'fas fa-clipboard-check', 
                bgColor: 'bg-emerald-700',
                label: 'Training Attendance', 
                route: 'training-attendance.index' 
            },
        ]
    },
    { 
        icon: 'fas fa-file-upload', 
        bgColor: 'bg-indigo-500',
        label: 'Upload File', 
        route: 'upload-file.index' 
    },
    { 
        icon: 'fas fa-folder-plus', 
        bgColor: 'bg-purple-500',
        label: 'Upload Dokumentasi', 
        route: 'upload-dokumentasi.index' 
    },
    { 
        icon: 'fas fa-history', 
        bgColor: 'bg-amber-500',
        label: 'Training Record', 
        route: 'training-record.index' 
    },
    { 
        icon: 'fas fa-chart-line', 
        bgColor: 'bg-rose-500',
        label: 'Key Performance Indicator', 
        route: 'key-performance-indicator.index' 
    },
    { 
        icon: 'fas fa-clipboard-check', 
        bgColor: 'bg-emerald-600',
        label: 'Training Evaluation', 
        route: 'training-evaluation.index' 
    },
    { 
        icon: 'fas fa-search', 
        bgColor: 'bg-slate-500',
        label: 'Audit Trail', 
        route: 'audit-trail.index' 
    },
    { 
        icon: 'fas fa-user', 
        bgColor: 'bg-cyan-500',
        label: 'Profile', 
        route: 'profile.dashboard' 
    },
];

const expandedMenu = ref(null); // default: tidak ada yang dibuka

const toggleMenu = (label) => {
    expandedMenu.value = expandedMenu.value === label ? null : label;
};
</script>

<template>
    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="w-[366px] bg-[#3d4a5c] text-white flex flex-col">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-600">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded flex items-center justify-center font-bold">
                        <img src="/images/logo_pipamas-removebg-preview.png" alt="Logo" class="h-8 w-auto" />
                    </div>
                    <div>
                        <div class="text-m text-gray-300 font-bold">Pipa Mas Putih</div>
                    </div>
                </div>
            </div>

            <!-- Menu Items -->
            <nav class="flex-1 overflow-y-auto">
                <div v-for="(item, index) in menuItems" :key="index">

                    <!-- Menu dengan Dropdown -->
                    <div v-if="item.hasDropdown" class="relative">
                        <div
                            class="w-full px-6 py-4 flex items-center gap-4 hover:bg-gray-700 transition text-left border-b border-gray-600">
                            <!-- ✅ Icon Lebih Kecil & Subtle -->
                            <div :class="`w-8 h-8 rounded flex items-center justify-center ${item.bgColor}`">
                                <i :class="`${item.icon} text-white text-sm`"></i>
                            </div>

                            <!-- Klik teks → navigasi ke route utama -->
                            <Link :href="route(item.route)"
                                class="text-sm font-medium flex-1 text-white hover:text-white">
                                {{ item.label }}
                            </Link>

                            <!-- Klik panah → toggle dropdown -->
                            <button @click.stop="toggleMenu(item.label)"
                                class="text-xs focus:outline-none text-gray-400 hover:text-white transition">
                                <i class="fas fa-chevron-down transition-transform text-xs"
                                    :class="{ 'rotate-180': expandedMenu === item.label }"></i>
                            </button>
                        </div>

                        <!-- Submenu -->
                       <!-- Submenu -->
<div v-if="expandedMenu === item.label" class="bg-gray-700">
    <Link v-for="(submenu, subindex) in item.submenu" :key="subindex"
        :href="route(submenu.route)"
        class="w-full px-12 py-3 flex items-center gap-3 hover:bg-gray-600 transition text-left block text-sm border-b border-gray-600">
        
        <!-- ✅ Icon dengan Background Warna untuk Submenu -->
        <div :class="`w-7 h-7 rounded flex items-center justify-center ${submenu.bgColor}`">
            <i :class="`${submenu.icon} text-white text-xs`"></i>
        </div>
        
        <span class="font-medium text-gray-300">{{ submenu.label }}</span>
    </Link>
</div>
                    </div>

                    <!-- Menu Biasa (tanpa dropdown) -->
                    <Link v-else :href="route(item.route)"
                        class="w-full px-6 py-4 flex items-center gap-4 hover:bg-gray-700 transition text-left block border-b border-gray-600">
                        <!-- ✅ Icon Lebih Kecil & Subtle -->
                        <div :class="`w-8 h-8 rounded flex items-center justify-center ${item.bgColor}`">
                            <i :class="`${item.icon} text-white text-sm`"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300">{{ item.label }}</span>
                    </Link>

                </div>
            </nav>

            <!-- User Profile at bottom -->
            <!-- User Profile and Logout at bottom -->
            <div class="p-6 border-t border-gray-600">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gray-400 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1 text-xs">
                        <div class="font-medium">{{ $page.props.auth.user.name }}</div>
                        <div class="text-gray-400">{{ $page.props.auth.user.email }}</div>
                    </div>
                </div>

                <!-- Logout Button -->
                <Link :href="route('logout')" method="post" as="button"
                    class="w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded transition text-center block">
                    Logout
                </Link>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <div class="bg-white shadow-sm px-8 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-900">{{ $page.props.title }}</h1>
                <div class="flex items-center gap-4">
                    <div class="text-right text-sm">
                        <div class="font-medium text-gray-900">{{ $page.props.auth.user.name }}</div>
                        <div class="text-gray-500">{{ $page.props.auth.user.email }}</div>
                    </div>
                    <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 p-8">
                <slot />
            </div>
        </div>
    </div>
</template>