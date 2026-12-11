<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import { useCartStore } from '../stores/cart';

const cart = useCartStore();

const form = useForm({
    customer_name: '',
    customer_phone: '',
    items: [],
});

function submit() {
    form.items = cart.items.map((item) => ({
        figure_id: item.id,
        quantity: item.quantity,
    }));

    form.post('/orders', {
        onSuccess: () => cart.clear(),
    });
}
</script>

<template>
    <Head title="ตะกร้าสินค้า - Fuzz box" />

    <AppLayout>
        <h1 class="text-2xl font-bold mb-4">🛒 ตะกร้าสินค้า</h1>

        <div v-if="cart.items.length === 0" class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500 mb-4">ตะกร้ายังว่างอยู่</p>
            <Link href="/figures" class="text-orange-600 hover:underline">ไปเลือกสินค้า →</Link>
        </div>

        <template v-else>
            <div class="bg-white rounded-lg shadow divide-y mb-6">
                <div
                    v-for="item in cart.items"
                    :key="item.id"
                    class="p-4 flex items-center justify-between gap-4"
                >
                    <div class="flex-1">
                        <p class="font-medium">{{ item.name }}</p>
                        <p class="text-sm text-gray-500">฿{{ item.price.toLocaleString() }} / ชิ้น</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button @click="cart.decrease(item.id)" class="w-8 h-8 rounded border hover:bg-gray-100">−</button>
                        <span class="w-8 text-center">{{ item.quantity }}</span>
                        <button @click="cart.add(item)" class="w-8 h-8 rounded border hover:bg-gray-100">+</button>
                    </div>

                    <p class="w-24 text-right font-bold">
                        ฿{{ (item.price * item.quantity).toLocaleString() }}
                    </p>

                    <button @click="cart.remove(item.id)" class="text-red-600 text-sm hover:underline">ลบ</button>
                </div>

                <div class="p-4 flex justify-between text-lg font-bold">
                    <span>รวม {{ cart.count }} ชิ้น</span>
                    <span class="text-orange-600">฿{{ cart.total.toLocaleString() }}</span>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 max-w-lg">
                <h2 class="text-lg font-bold mb-4">ข้อมูลผู้สั่ง</h2>

                <form @submit.prevent="submit">
                    <div class="mb-4">
                        <label class="block font-medium mb-1">ชื่อ</label>
                        <input v-model="form.customer_name" type="text"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <p v-if="form.errors.customer_name" class="text-red-600 text-sm mt-1">{{ form.errors.customer_name }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">เบอร์โทร</label>
                        <input v-model="form.customer_phone" type="tel"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <p v-if="form.errors.customer_phone" class="text-red-600 text-sm mt-1">{{ form.errors.customer_phone }}</p>
                    </div>

                    <p v-if="form.errors.items" class="bg-red-50 border border-red-300 text-red-700 rounded-lg px-3 py-2 mb-4 text-sm">
                        ⚠️ {{ form.errors.items }}
                    </p>

                    <button type="submit" :disabled="form.processing"
                            class="w-full bg-orange-500 hover:bg-orange-600 disabled:opacity-50 text-white px-4 py-3 rounded-lg font-medium">
                        {{ form.processing ? 'กำลังสั่งซื้อ...' : 'ยืนยันการสั่งซื้อ' }}
                    </button>

                    <p class="text-xs text-gray-500 mt-2">ราคาสุดท้ายคิดจากราคาปัจจุบันของร้าน ณ ตอนกดสั่งซื้อ</p>
                </form>
            </div>
        </template>
    </AppLayout>
</template>