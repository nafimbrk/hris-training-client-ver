<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const profileForm = useForm({
    name: props.user?.name || '',
    email: props.user?.email || '',
    phone: props.user?.phone || '',
    address: props.user?.address || '',
    profile_photo: null,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

// Store the temp preview for newly selected file
const tempImagePreview = ref(null);

// Computed property for image preview - reactive to props changes
const imagePreview = computed(() => {
    // Show temp preview if user just selected a new file
    if (tempImagePreview.value) {
        return tempImagePreview.value;
    }
    // Show stored photo from database
    if (props.user?.profile_photo_path) {
        return '/storage/' + props.user.profile_photo_path;
    }
    // Default placeholder
    return 'https://via.placeholder.com/150';
});

const showPasswordForm = ref(false);

const handleImageUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (event) => {
            tempImagePreview.value = event.target.result;
        };
        reader.readAsDataURL(file);
        profileForm.profile_photo = file;
    }
};

const submitProfile = () => {
    profileForm.transform(data => ({
        ...data,
        _method: 'PATCH',
        profile_photo: data.profile_photo || undefined,
    })).post(route('profile.update'), {
        forceFormData: true,
        onSuccess: () => {
            profileForm.profile_photo = null;
            tempImagePreview.value = null;
        },
    });
};

const submitPassword = () => {
    passwordForm.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset();
            showPasswordForm.value = false;
        },
        onError: () => {
            if (passwordForm.errors.current_password) {
                passwordForm.reset('password', 'password_confirmation');
                passwordForm.refs.current_password.focus();
            }
        },
    });
};
</script>

<template>

    <Head title="Dashboard Profile" />

    <DashboardLayout>
        <div class="bg-white">
            <!-- Header -->
            <div class="flex justify-between items-center p-8 border-b-2 border-gray-900">
                <h2 class="text-3xl font-bold text-gray-900">Dashboard Profile</h2>
            </div>

            <!-- Edit Profile Section -->
            <div class="px-8 py-8 border-b border-gray-200">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Edit Profile</h3>
                        <p class="text-sm text-gray-600">Ubah informasi profil Anda di bawah ini</p>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-8">
                    <form @submit.prevent="submitProfile" enctype='multipart/form-data'>
                        <!-- Profile Image Upload -->
                        <div class="flex justify-center mb-12">
                            <div class="relative">
                                <img :src="imagePreview" alt="Profile"
                                    class="w-40 h-40 rounded-full object-cover shadow-lg">
                                <label
                                    class="absolute bottom-0 right-0 bg-blue-600 hover:bg-blue-700 text-white rounded-full p-3 cursor-pointer transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" />
                                    </svg>
                                    <input type="file" accept="image/*" @change="handleImageUpload" class="hidden"
                                        name="profile_photo">
                                </label>
                            </div>
                        </div>

                        <!-- Form Fields -->
                        <div class="max-w-2xl mx-auto space-y-6">
                            <!-- Nama Lengkap -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded border border-gray-200">
                                    <svg class="w-6 h-6 text-gray-400 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <input v-model="profileForm.name" type="text"
                                        class="flex-1 border-0 bg-transparent outline-none text-gray-900 placeholder-gray-500"
                                        placeholder="Masukkan nama lengkap" />
                                </div>
                                <p v-if="profileForm.errors.name" class="mt-1 text-sm text-red-600">{{
                                    profileForm.errors.name }}</p>
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded border border-gray-200">
                                    <svg class="w-6 h-6 text-gray-400 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path
                                            d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                    </svg>
                                    <input v-model="profileForm.email" type="email"
                                        class="flex-1 border-0 bg-transparent outline-none text-gray-900 placeholder-gray-500"
                                        placeholder="Masukkan email" />
                                </div>
                                <p v-if="profileForm.errors.email" class="mt-1 text-sm text-red-600">{{
                                    profileForm.errors.email }}</p>
                            </div>

                            <!-- Nomor Telepon -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded border border-gray-200">
                                    <svg class="w-6 h-6 text-gray-400 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path
                                            d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773c.26.559.738 1.348 1.684 2.294.946.946 1.735 1.424 2.294 1.684l.773-1.548a1 1 0 011.06-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2.57C6.75 18 3 14.25 3 9.57V5a1 1 0 011-1h2.153z" />
                                    </svg>
                                    <input v-model="profileForm.phone" type="tel"
                                        class="flex-1 border-0 bg-transparent outline-none text-gray-900 placeholder-gray-500"
                                        placeholder="Masukkan nomor telepon" />
                                </div>
                                <p v-if="profileForm.errors.phone" class="mt-1 text-sm text-red-600">{{
                                    profileForm.errors.phone }}</p>
                            </div>

                            <!-- Alamat -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                                <div class="flex items-start gap-4 p-4 bg-gray-50 rounded border border-gray-200">
                                    <svg class="w-6 h-6 text-gray-400 flex-shrink-0 mt-1" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <textarea v-model="profileForm.address"
                                        class="flex-1 border-0 bg-transparent outline-none text-gray-900 placeholder-gray-500 resize-none"
                                        placeholder="Masukkan alamat" rows="3" />
                                </div>
                                <p v-if="profileForm.errors.address" class="mt-1 text-sm text-red-600">{{
                                    profileForm.errors.address }}</p>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end pt-6">
                                <button type="submit"
                                    class="px-8 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded text-sm font-medium transition disabled:bg-gray-400"
                                    :disabled="profileForm.processing">
                                    <span v-if="!profileForm.processing">Simpan Perubahan</span>
                                    <span v-else>Menyimpan...</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password Section -->
            <div class="px-8 py-8 border-b border-gray-200">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Ganti Password</h3>
                        <p class="text-sm text-gray-600">Pastikan password Anda kuat dan aman</p>
                    </div>
                    <button @click="showPasswordForm = !showPasswordForm"
                        class="px-4 py-2 text-sm font-medium border border-gray-300 rounded hover:bg-gray-50 transition">
                        {{ showPasswordForm ? 'Tutup' : 'Ubah Password' }}
                    </button>
                </div>

                <div v-if="showPasswordForm" class="border-t border-gray-200 pt-8">
                    <form @submit.prevent="submitPassword" class="max-w-2xl mx-auto space-y-6">
                        <!-- Current Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded border border-gray-200">
                                <svg class="w-6 h-6 text-gray-400 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <input v-model="passwordForm.current_password" type="password"
                                    class="flex-1 border-0 bg-transparent outline-none text-gray-900 placeholder-gray-500"
                                    placeholder="Masukkan password saat ini" />
                            </div>
                            <p v-if="passwordForm.errors.current_password" class="mt-1 text-sm text-red-600">{{
                                passwordForm.errors.current_password }}</p>
                        </div>

                        <!-- New Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded border border-gray-200">
                                <svg class="w-6 h-6 text-gray-400 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <input v-model="passwordForm.password" type="password"
                                    class="flex-1 border-0 bg-transparent outline-none text-gray-900 placeholder-gray-500"
                                    placeholder="Masukkan password baru" />
                            </div>
                            <p v-if="passwordForm.errors.password" class="mt-1 text-sm text-red-600">{{
                                passwordForm.errors.password }}</p>
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded border border-gray-200">
                                <svg class="w-6 h-6 text-gray-400 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <input v-model="passwordForm.password_confirmation" type="password"
                                    class="flex-1 border-0 bg-transparent outline-none text-gray-900 placeholder-gray-500"
                                    placeholder="Konfirmasi password baru" />
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-6">
                            <button type="submit"
                                class="px-8 py-2 bg-red-600 hover:bg-red-700 text-white rounded text-sm font-medium transition disabled:bg-gray-400"
                                :disabled="passwordForm.processing">
                                <span v-if="!passwordForm.processing">Ganti Password</span>
                                <span v-else>Memproses...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
