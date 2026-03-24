<!-- resources/js/Pages/Auth/ResetPassword.vue -->
<template>
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="text-center text-2xl font-bold text-gray-900">Reset Password</h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Masukkan password baru untuk akun Anda
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                <form class="space-y-6" @submit.prevent="submit">
                    <!-- Hidden fields -->
                    <input type="hidden" v-model="form.token" />

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Password Baru
                        </label>
                        <div class="mt-1 relative">
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                v-model="form.password"
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm pr-10"
                                placeholder="Minimal 8 karakter"
                            />
                            <button 
                                type="button" 
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-500 hover:text-gray-700"
                            >
                                <svg v-if="!showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 012.553-5.372A9.97 9.97 0 0112 5c3.569 0 6.907 1.569 9.167 4.5.166.24.283.507.333.792m1.218 4.681c-.25 .07-.514.07-.769 0m-1.218 0a6.024 6.024 0 01-3.769 0m-1.218 0c-.25 0-.514-.07-.769 0m-1.218 0a6.024 6.024 0 01-3.769 0m-1.218 0c-.25 0-.514.07-.769 0m1.218 0a6.024 6.024 0 013.769 0m1.218 0c.25 0 .514-.07.769 0m1.218 0a6.024 6.024 0 013.769 0m1.218 0c.25 0 .514.07.769 0m1.218 0a6.024 6.024 0 013.769 0m1.218 0c.25 0 .514-.07.769 0" />
                                </svg>
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="mt-2 text-sm text-red-600">
                            {{ form.errors.password }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Minimal 8 karakter, kombinasi huruf dan angka
                        </p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            Konfirmasi Password
                        </label>
                        <div class="mt-1 relative">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                :type="showPasswordConfirmation ? 'text' : 'password'"
                                required
                                v-model="form.password_confirmation"
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm pr-10"
                                placeholder="Ulangi password baru"
                            />
                            <button 
                                type="button" 
                                @click="showPasswordConfirmation = !showPasswordConfirmation"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-500 hover:text-gray-700"
                            >
                                <svg v-if="!showPasswordConfirmation" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 012.553-5.372A9.97 9.97 0 0112 5c3.569 0 6.907 1.569 9.167 4.5.166.24.283.507.333.792m1.218 4.681c-.25 .07-.514.07-.769 0m-1.218 0a6.024 6.024 0 01-3.769 0m-1.218 0c-.25 0-.514-.07-.769 0m-1.218 0a6.024 6.024 0 01-3.769 0m-1.218 0c-.25 0-.514.07-.769 0m1.218 0a6.024 6.024 0 013.769 0m1.218 0c.25 0 .514-.07.769 0m1.218 0a6.024 6.024 0 013.769 0m1.218 0c.25 0 .514.07.769 0m1.218 0a6.024 6.024 0 013.769 0m1.218 0c.25 0 .514-.07.769 0" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-800 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Password' }}
                        </button>
                    </div>
                </form>

                <!-- Back to Login -->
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
</template>

<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    token: String,
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const form = useForm({
    token: props.token,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    if (form.password !== form.password_confirmation) {
        form.setError('password_confirmation', 'Password tidak cocok');
        return;
    }
    
    form.put(route('password.reset.submit'), {
        preserveState: true,
        onSuccess: () => {
            // Redirect ke login di-handle backend
        }
    });
};
</script>