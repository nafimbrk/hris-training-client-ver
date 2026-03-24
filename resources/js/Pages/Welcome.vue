<script setup>
import { Head } from '@inertiajs/vue3'

// Opsional: jika Anda ingin tetap bisa login via navbar
// Tapi karena ini landing publik, biasanya tidak perlu auth di sini
</script>

<template>

    <Head title="PT. Pipa Mas Putih" />

    <!-- Header -->
<header class="bg-white shadow-sm border-b sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Left: Logo & Company Name -->
            <div class="flex items-center space-x-3">
                <img src="/images/logo pipamas.png" alt="Logo Pipa Mas" class="h-10 w-auto" />
                <div class="hidden md:block">
                    <h1 class="text-lg font-bold text-gray-900">PT. Pipa Mas Putih</h1>
                </div>
            </div>

            <!-- Right: Navigation & Login -->
            <div class="flex items-center space-x-6">
                <!-- Home Link -->
                <a href="/" 
                   class="text-gray-700 hover:text-blue-600 font-medium transition">
                    Home
                </a>
                
                <!-- About Us Link -->
                <a href="/about" 
                   class="text-gray-700 hover:text-blue-600 font-medium transition">
                    About Us
                </a>

                <!-- Login Button -->
                <a href="/login" 
                   class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition">
                    Login
                </a>
            </div>

        </div>
    </div>
</header>

    <!-- Hero Section -->
<section class="relative h-[500px] overflow-hidden">

    <!-- Background Image -->
    <img src="/images/lp pipamas.jpg"
         alt="Pipa Mas Team"
         class="w-full h-full object-cover" />

    <!-- Dark Overlay (menggelapkan gambar) -->
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- Content -->
    <div class="absolute inset-0 flex flex-col justify-center px-6 text-white">
        <div class="max-w-5xl mx-auto text-center">

            <h2 class="text-4xl md:text-5xl font-semibold mb-3 leading-tight drop-shadow-lg">
                Sistem Informasi Pelatihan Karyawan
            </h2>

            <h3 class="text-3xl md:text-4xl font-medium mb-6 text-blue-300 drop-shadow-lg">
                PT. Pipa Mas Putih
            </h3>

            <p class="text-lg text-gray-200 max-w-2xl mx-auto leading-relaxed drop-shadow-md">
                Mengelola sumber daya manusia dengan teknologi terdepan 
                untuk perusahaan manufaktur pipa terkemuka di Indonesia.
            </p>

        </div>
    </div>

</section>

    <!-- Kegiatan Section -->
    <section class="py-12 bg-gray-100">
        <div class="container mx-auto px-6">
            <h2 class="text-2xl font-bold text-center mb-2">Kegiatan di Pipa Mas Batam</h2>
            <p class="text-center text-gray-700 mb-10">
                Dokumentasi kegiatan dan aktivitas harian karyawan Pipa Mas Putih di fasilitas produksi Batam
            </p>

           <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- Card 1: Fasilitas Produksi -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="overflow-hidden rounded mb-4">
            <img src="/images/lp produksi.jpg" alt="Fasilitas Produksi"
                 class="w-full h-48 object-cover rounded" />
        </div>
        <h3 class="font-bold text-lg mb-2 text-gray-900">Fasilitas Produksi</h3>
        <p class="text-gray-600">
            Fasilitas manufaktur pipa modern dengan teknologi terdepan dan standar kualitas internasional.
        </p>
    </div>

    <!-- Card 2: Meeting & Koordinasi -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="overflow-hidden rounded mb-4">
            <img src="/images/lp meeting.jpeg" alt="Meeting & Koordinasi"
                 class="w-full h-48 object-cover rounded" />
        </div>
        <h3 class="font-bold text-lg mb-2 text-gray-900">Meeting & Koordinasi</h3>
        <p class="text-gray-600">
            Koordinasi antar tim dan divisi untuk memastikan kelancaran operasional dan pengembangan SDM.
        </p>
    </div>

    <!-- Card 3: Tim Kerja Profesional -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="overflow-hidden rounded mb-4">
            <img src="/images/lp tim kerja.jpg" alt="Tim Kerja Profesional"
                 class="w-full h-48 object-cover rounded" />
        </div>
        <h3 class="font-bold text-lg mb-2 text-gray-900">Tim Kerja Profesional</h3>
        <p class="text-gray-600">
            Tim kerja yang berpengalaman dan profesional dalam bidang manufaktur dan manajemen SDM.
        </p>
    </div>

</div>
        </div>
    </section>

    <!-- Fitur Utama Section - Dengan Font Awesome -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

                <!-- 1. Manajemen Karyawan -->
                <div class="text-center group">
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-200 transition">
                        <!-- ✅ Font Awesome: User Group -->
                        <i class="fas fa-users text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-gray-900">Manajemen Karyawan</h3>
                    <p class="text-gray-600">Kelola data karyawan secara terpusat dan efisien</p>
                </div>

                <!-- 2. Training Program -->
                <div class="text-center group">
                    <div
                        class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-green-200 transition">
                        <!-- ✅ Font Awesome: Graduation Cap -->
                        <i class="fas fa-graduation-cap text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-gray-900">Training Program</h3>
                    <p class="text-gray-600">Program pelatihan dan pengembangan kompetensi SDM</p>
                </div>

                <!-- 3. Performance KPI -->
                <div class="text-center group">
                    <div
                        class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition">
                        <!-- ✅ Font Awesome: Chart Bar -->
                        <i class="fas fa-chart-bar text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-gray-900">Performance KPI</h3>
                    <p class="text-gray-600">Evaluasi kinerja dan monitoring indikator pencapaian</p>
                </div>

                <!-- 4. Attendance -->
                <div class="text-center group">
                    <div
                        class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-orange-200 transition">
                        <!-- ✅ Font Awesome: Clock -->
                        <i class="fas fa-clock text-orange-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2 text-gray-900">Attendance</h3>
                    <p class="text-gray-600">Sistem absensi digital dan rekap kehadiran real-time</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-6 text-center">
            <div class="flex justify-center items-center space-x-4 mb-4">
                <img src="/images/logo_pipamas-removebg-preview.png" alt="Logo Pipa Mas" class="h-8 w-auto" />
                <h3 class="text-xl font-bold">Pipa Mas Putih</h3>
            </div>
            <p class="text-sm">
                Sistem Informasi Pelatihan Karyawan PT. Pipa Mas Putih
            </p>
        </div>
    </footer>
</template>

<style scoped>
/* Opsional: tambahkan custom style jika perlu */
</style>