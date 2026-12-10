<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';

const form = useForm({
    email: '',
    password: '',
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="เข้าสู่ระบบ - Fuzz box" />

    <AppLayout>
        <div class="bg-white rounded-lg shadow p-6 max-w-sm mx-auto">
            <h1 class="text-2xl font-bold mb-6 text-center">🔐 เข้าสู่ระบบ</h1>

            <form @submit.prevent="submit">
                <div class="mb-4">
                    <label class="block font-medium mb-1">อีเมล</label>
                    <input v-model="form.email" type="email"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                    <p v-if="form.errors.email" class="text-red-600 text-sm mt-1">{{ form.errors.email }}</p>
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-1">รหัสผ่าน</label>
                    <input v-model="form.password" type="password"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                    <p v-if="form.errors.password" class="text-red-600 text-sm mt-1">{{ form.errors.password }}</p>
                </div>

                <button type="submit" :disabled="form.processing"
                        class="w-full bg-orange-500 hover:bg-orange-600 disabled:opacity-50 text-white px-4 py-2 rounded-lg">
                    {{ form.processing ? 'กำลังเข้าสู่ระบบ...' : 'เข้าสู่ระบบ' }}
                </button>
            </form>
        </div>
    </AppLayout>
</template>