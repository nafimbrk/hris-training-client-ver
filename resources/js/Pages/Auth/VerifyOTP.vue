<!-- resources/js/Pages/Auth/VerifyOTP.vue -->
<template>
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="text-center text-2xl font-bold text-gray-900">Verifikasi Kode</h2>
            <p v-if="props.status == 'Kode verifikasi telah dikirim ke WhatsApp Anda.'" class="mt-2 text-center text-sm text-gray-600">
                Kode verifikasi telah dikirim ke WhatsApp: <span class="font-semibold">{{ phone_masked }}</span>
            </p>
            <p v-else class="mt-2 text-center text-sm text-gray-600">
                Kode verifikasi telah dikirim ulang ke WhatsApp: <span class="font-semibold">{{ phone_masked }}</span>
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                <form class="space-y-6" @submit.prevent="submit">
                    <!-- OTP Input -->
                    <div>
                        <label for="otp" class="block text-sm font-medium text-gray-700">
                            Kode Verifikasi (6 digit)
                        </label>
                        <div class="mt-1">
                            <input
                                id="otp"
                                name="otp"
                                type="text" 
                                maxlength="6"
                                pattern="[0-9]{6}"
                                inputmode="numeric"
                                required
                                v-model="form.otp"
                                @input="formatOTP"
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm text-center text-2xl tracking-widest"
                                placeholder="000000"
                            />
                        </div>
                        <p v-if="form.errors?.otp" class="mt-2 text-sm text-red-600">
                            {{ form.errors.otp }}
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button
                            type="submit"
                            :disabled="form.processing || form.otp.length !== 6"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-800 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Memverifikasi...' : 'Verifikasi' }}
                        </button>
                    </div>
                </form>

                <!-- 🔗 Link: Kirim ulang kode / Ganti nomor -->
                <div class="mt-6 text-center space-y-2">
                    <button
                        @click="resendCode"
                        :disabled="resendDisabled"
                        class="text-sm text-gray-600 hover:text-gray-900 disabled:opacity-50"
                    >
                        {{ resendDisabled ? `Kirim ulang dalam ${countdown}s` : 'Kirim ulang kode' }}
                    </button>
                    
                    <div class="text-xs text-gray-500">
                        <Link :href="route('password.back-to-phone')" class="hover:text-gray-700 underline">
                            Ganti nomor WhatsApp
                        </Link>
                    </div>
                </div>

                <!-- Back to Forgot Password -->
                <div class="mt-4">
                    <Link
                        :href="route('password.request')"
                        class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
                    >
                        ← Kembali
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { useForm, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    phone_masked: String,
    status: String,
});

const form = useForm({ otp: '' });
const resendDisabled = ref(false);
const countdown = ref(60);
let countdownInterval = null;

const formatOTP = () => {
    form.otp = form.otp.replace(/[^0-9]/g, '').slice(0, 6);
};

// const submit = () => {
//     if (form.otp.length !== 6) return;
//     form.post(route('password.verify-otp'), { preserveState: true });
// };

const submit = () => {
    if (form.otp.length !== 6) return;
    
    form.post(route('password.verify-otp'), {
        preserveState: true,
        preserveScroll: true,
        onError: () => {
            // ✅ Clear OTP + error state, tetap di halaman sama
            form.reset('otp');
            
            // Auto-focus biar user langsung ketik ulang
            document.getElementById('otp')?.focus();
        }
    });
};

const resendCode = async () => {
    if (resendDisabled.value) return;

    try {
        const response = await router.post(route('password.resend-otp'), {}, {
            preserveState: true,
            onSuccess: () => {
                startCountdown();
            },
            onError: () => {
                alert('Gagal mengirim ulang kode. Silakan coba lagi.');
            }
        });
    } catch (error) {
        console.error('Failed to resend OTP:', error);
    }
};

const startCountdown = () => {
    resendDisabled.value = true;
    countdown.value = 60;
    
    countdownInterval = setInterval(() => {
        countdown.value--;
        if (countdown.value <= 0) {
            clearInterval(countdownInterval);
            resendDisabled.value = false;
        }
    }, 1000);
};

onMounted(() => {
    document.getElementById('otp')?.focus();
});

onBeforeUnmount(() => {
    if (countdownInterval) clearInterval(countdownInterval);
});
</script>