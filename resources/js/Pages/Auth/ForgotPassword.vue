<!-- resources/js/Pages/Auth/ForgotPassword.vue -->
<template>
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="text-center text-2xl font-bold text-gray-900">Lupa Password</h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Masukkan nomor WhatsApp terdaftar. Kami akan mengirim kode verifikasi.
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                <form class="space-y-6" @submit.prevent="submit">
                    <!-- WhatsApp Number Field -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">
                            Nomor WhatsApp
                        </label>
                        <div class="mt-1">
                            <input
                                id="phone"
                                name="phone"
                                type="text"
                                autocomplete="tel"
                                required
                                v-model="form.phone"
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="contoh: 081234567890 atau 628123456789"
                            />
                        </div>
                        <p v-if="form.errors.phone" class="mt-2 text-sm text-red-600">
                            {{ form.errors.phone }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Nomor WhatsApp yang terdaftar di sistem HRIS
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-800 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Mengirim...' : 'Kirim Kode Verifikasi' }}
                        </button>
                    </div>
                </form>

                <!-- Back to Login -->
                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-500">Atau</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <Link
                            :href="route('login')"
                            class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            ← Kembali ke Login
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';

defineProps({
    status: String,
});

const form = useForm({
    phone: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>