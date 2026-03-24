<template>
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="text-center text-2xl font-bold text-gray-900">HRIS Pipa Mas Putih</h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Silakan login untuk melanjutkan
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                
                <!-- ✅ FLASH MESSAGE (Success) -->
                <div v-if="$page.props.status" 
                     class="mb-4 p-4 bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 rounded-r-lg text-green-800 text-sm shadow-sm flex items-start justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>{{ $page.props.status }}</span>
                    </div>
                    <button @click="$page.props.status = null" class="ml-4 text-green-600 hover:text-green-800 font-bold">×</button>
                </div>

                <!-- ✅ ERROR MESSAGE (Login Failed) -->
                <div v-if="form.errors.email" 
                     class="mb-4 p-4 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-r-lg text-red-800 text-sm shadow-sm flex items-start justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ form.errors.email }}</span>
                    </div>
                    <button @click="form.clearErrors()" class="ml-4 text-red-600 hover:text-red-800 font-bold">×</button>
                </div>

                <form class="space-y-6" @submit.prevent="login">
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" autocomplete="email" required
                                v-model="form.email"
                                :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': form.errors.email }"
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="contoh@pipamas.com" />
                        </div>
                        <!-- Inline error for email -->
                        <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="mt-1 relative">
                            <input id="password" name="password" :type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password" required v-model="form.password"
                                :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': form.errors.password }"
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="Password" />
                            <button type="button" @click="togglePasswordVisibility"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5">
                                <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 012.553-5.372A9.97 9.97 0 0112 5c3.569 0 6.907 1.569 9.167 4.5.166.24.283.507.333.792m1.218 4.681c-.25 .07-.514.07-.769 0m-1.218 0a6.024 6.024 0 01-3.769 0m-1.218 0c-.25 0-.514-.07-.769 0m-1.218 0a6.024 6.024 0 01-3.769 0m-1.218 0c-.25 0-.514.07-.769 0m1.218 0a6.024 6.024 0 013.769 0m1.218 0c.25 0 .514-.07.769 0m1.218 0a6.024 6.024 0 013.769 0m1.218 0c.25 0 .514.07.769 0m1.218 0a6.024 6.024 0 013.769 0m1.218 0c.25 0 .514-.07.769 0" />
                                </svg>
                            </button>
                        </div>
                        <!-- Inline error for password -->
                        <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
                    </div>

                    <!-- Login Button -->
                    <div>
                        <button type="submit" :disabled="form.processing"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-800 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50">
                            {{ form.processing ? 'Memproses...' : 'Login' }}
                        </button>
                    </div>
                </form>

                <!-- Forgot Password Link -->
                <div class="mt-4">
                    <Link
                        :href="route('password.request')"
                        class="text-sm text-gray-600 hover:text-gray-900 underline"
                    >
                        Lupa password?
                    </Link>
                </div>

            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { router, Link, useForm } from '@inertiajs/vue3'

defineProps({
    status: String,
    canResetPassword: Boolean,
});

const showPassword = ref(false)

const form = useForm({
    email: '',
    password: ''
})

function togglePasswordVisibility() {
    showPassword.value = !showPassword.value
}

function login() {
    form.post(route('login'), {  // ✅ Pakai form.post() dari Inertia
        preserveState: true,
        preserveScroll: true,
        onError: () => {
            // Jangan clear form saat error
            form.password = ''  // Optional: clear password saja
        },
        onSuccess: () => {
            // Clear form jika sukses
            form.reset()
        }
    })
}
</script>