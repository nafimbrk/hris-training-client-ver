<template>
    <div class="font-sans antialiased">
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
                        <a href="/" class="text-gray-700 hover:text-blue-600 font-medium transition">
                            Home
                        </a>

                        <!-- About Us Link -->
                        <a href="/about" class="text-gray-700 hover:text-blue-600 font-medium transition">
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

        <!-- Hero Section (Tentang Pipa Mas Putih) -->
        <section class="bg-gray-800 text-white py-16">
            <div class="container mx-auto px-6 text-center">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">Tentang Pipa Mas Putih</h1>
                <p class="text-lg max-w-4xl mx-auto">
                    Perusahaan manufaktur pipa terkemuka di Indonesia yang berkomitmen pada kualitas, inovasi, dan
                    pengembangan sumber daya manusia
                </p>
            </div>
        </section>

        <!-- Content Section -->
        <section class="py-12 bg-white">
            <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column: Text & Stats -->
                <div class="space-y-6">
                    <div>
                        <p class="mb-4">
                            PT. Pipa Mas Putih adalah perusahaan manufaktur pipa yang didirikan dengan visi menjadi
                            pemimpin industri pipa di Indonesia,
                            dengan operasional yang tersebar di tiga lokasi: Head Office di Jakarta, Pabrik Assembly di
                            Batam, dan Repair Shop di Riau, kami melayani kebutuhan pipa untuk berbagai sektor industri
                            dengan standar kualitas internasional.
                        </p>
                        <p>
                            Dengan fasilitas produksi modern dan tim yang berpengalaman, kami berkomitmen memberikan
                            produk berkualitas tinggi dan layanan terbaik kepada seluruh pelanggan.
                        </p>
                    </div>

                    <!-- Stats Boxes -->
                    <div class="grid grid-cols-2 gap-4 mt-8">
                        <div class="bg-gray-200 p-6 text-center rounded">
                            <div class="text-2xl font-bold">1984</div>
                            <div class="text-sm mt-2">Tahun Berdiri</div>
                        </div>
                        <div class="bg-gray-200 p-6 text-center rounded">
                            <div class="text-2xl font-bold">300+</div>
                            <div class="text-sm mt-2">Karyawan</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Image -->
                <div class="rounded overflow-hidden shadow">
                    <img src="/images/lp pipamas2.jpg" alt="Pekerja di lini produksi Pipa Mas Putih"
                        class="w-full h-auto object-cover" />
                </div>
            </div>
        </section>

        <!-- Visi & Misi Section -->
        <section class="py-12 bg-gray-50">
            <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Visi Box -->
                <div class="bg-white p-6 rounded-lg shadow border">
                    <h2 class="text-xl font-bold mb-4">Visi</h2>
                    <p class="leading-relaxed">
                        Menjadi perusahaan manufaktur pipa terdepan di Indonesia yang mengutamakan kualitas, inovasi,
                        dan keberlanjutan untuk memenuhi kebutuhan industri nasional dan internasional.
                    </p>
                </div>

                <!-- Misi Box -->
                <div class="bg-white p-6 rounded-lg shadow border">
                    <h2 class="text-xl font-bold mb-4">Misi</h2>
                    <ul class="list-disc pl-5 space-y-2">
                        <li>Meproduksi pipa berkualitas tinggi dengan standar internasional</li>
                        <li>Mengembangkan inovasi teknologi produksi berkelanjutan</li>
                        <li>Membangun tim profesional melalui pengembangan SDM</li>
                        <li>Memberikan layanan terbaik kepada pelanggan</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="container mx-auto px-6 text-center">
                <div class="flex justify-center items-center space-x-4 mb-4">
                    <img src="/images/logo_pipamas-removebg-preview.png" alt="Logo Pipa Mas" class="h-8 w-auto" />
                    <h3 class="text-xl font-bold">Pipa Mas Putih</h3>
                </div>
                <p class="text-sm">
                    Sistem manajemen sumber daya manusia terpadu untuk PT. Pipa Mas Putih
                </p>
            </div>
        </footer>
    </div>
</template>

<script setup>
// Tidak ada script tambahan diperlukan untuk halaman statis ini
</script>