<template>
    <div class="font-sans antialiased">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b">
            <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <img src="/images/logo-pipamas.png" alt="Logo Pipa Mas" class="h-10 w-auto" />
                    <h1 class="text-xl font-bold">HRIS PT. Pipa Mas Putih</h1>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-700 hover:text-blue-600">About Us</a>
                    <button class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">Login</button>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="relative h-[500px] overflow-hidden">
            <img src="/images/hero-bg.jpg" alt="Pipa Mas Team" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center px-10 text-white">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Sistem HRIS Terpadu<br />untuk Pipa Mas Putih</h2>
                <p class="text-lg max-w-lg">
                    Mengelola sumber daya manusia dengan teknologi terdepan untuk perusahaan manufaktur pipa terkemuka
                    di Indonesia.
                </p>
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
                    <!-- Card 1 -->
                    <div class="bg-white rounded shadow p-4">
                        <img src="/images/facility.jpg" alt="Fasilitas Produksi"
                            class="w-full h-48 object-cover rounded mb-4" />
                        <h3 class="font-bold text-lg mb-2">Fasilitas Produksi</h3>
                        <p class="text-gray-700">
                            Fasilitas manufaktur pipa modern dengan teknologi terdepan dan standar kualitas
                            internasional.
                        </p>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white rounded shadow p-4">
                        <img src="/images/meeting.jpg" alt="Meeting & Koordinasi"
                            class="w-full h-48 object-cover rounded mb-4" />
                        <h3 class="font-bold text-lg mb-2">Meeting & Koordinasi</h3>
                        <p class="text-gray-700">
                            Koordinasi antar tim dan divisi untuk memastikan kelancaran operasional dan pengembangan
                            SDM.
                        </p>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white rounded shadow p-4">
                        <img src="/images/team.jpg" alt="Tim Kerja Profesional"
                            class="w-full h-48 object-cover rounded mb-4" />
                        <h3 class="font-bold text-lg mb-2">Tim Kerja Profesional</h3>
                        <p class="text-gray-700">
                            Tim kerja yang berpengalaman dan profesional dalam bidang manufaktur dan manajemen SDM.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Fitur Utama Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Fitur 1 -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14a4 4 0 014-4h4M8 14a4 4 0 01-4-4H8m4 8v6m4-6v6" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Manajemen Karyawan</h3>
                        <p class="text-gray-700">Kelola data karyawan secara terpusat</p>
                    </div>

                    <!-- Fitur 2 -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.255 23.255 0 0021 12c0-1.313-.814-2.392-2.033-2.552A16.284 16.284 0 005.693 5.693A23.275 23.275 0 0012 21c1.313 0 2.392-.814 2.552-2.033l1.824-1.824L18 18v-6h6v6l-1.824 1.824z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Training Program</h3>
                        <p class="text-gray-700">Program pelatihan dan pengembangan SDM</p>
                    </div>

                    <!-- Fitur 3 -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 6v.01M12 18h.01M18 18h.01M12 12h.01M12 6h.01M6 6h.01M6 12h.01M6 18h.01" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Performance KPI</h3>
                        <p class="text-gray-700">Evaluasi kinerja dan indikator pencapaian</p>
                    </div>

                    <!-- Fitur 4 -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17V7m0 10v2m0-2a2 2 0 012-2h6a2 2 0 012 2v2a2 2 0 01-2 2H9a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Attendance</h3>
                        <p class="text-gray-700">Sistem absensi dan kehadiran karyawan</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8">
            <div class="container mx-auto px-6 text-center">
                <div class="flex justify-center items-center space-x-4 mb-4">
                    <img src="/images/logo-pipamas.png" alt="Logo Pipa Mas" class="h-8 w-auto" />
                    <h3 class="text-xl font-bold">HRIS Pipa Mas Putih</h3>
                </div>
                <p class="text-sm">
                    Sistem manajemen sumber daya manusia terpadu untuk PT. Pipa Mas Putih
                </p>
            </div>
        </footer>
    </div>
</template>

<script>
export default {
    name: 'LandingPage',
}
</script>