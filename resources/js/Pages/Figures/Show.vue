<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import { useCartStore } from '../../stores/cart';

const props = defineProps({
    figure: Object,
    can: Object,
});

const cart = useCartStore();

function destroy() {
    if (confirm(`ลบ ${props.figure.name} จริงไหม?`)) {
        router.delete(`/figures/${props.figure.id}`);
    }
}
</script>

<template>
    <Head :title="`${figure.name} - Fuzz box`" />

    <AppLayout>
        <Link href="/figures" class="text-sm text-gray-500 hover:underline">
            ← กลับไปหน้ารวม
        </Link>

        <div class="bg-white rounded-lg shadow p-6 mt-4">
            <h1 class="text-2xl font-bold mb-4">{{ figure.name }}</h1>

            <p class="text-3xl text-orange-600 font-bold mb-2">
                ฿{{ figure.price.toLocaleString() }}
            </p>

            <p v-if="figure.stock > 0" class="text-green-600 mb-6">
                ✅ คงเหลือ {{ figure.stock }} ชิ้น
            </p>
            <p v-else class="text-red-600 mb-6">❌ สินค้าหมด</p>

            <div class="flex gap-2">
                <button
                    v-if="figure.stock > 0"
                    @click="cart.add(figure)"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg"
                >
                    🛒 ใส่ตะกร้า
                </button>

                <Link
                    v-if="can.update"
                    :href="`/figures/${figure.id}/edit`"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg"
                >
                    ✏️ แก้ไข
                </Link>

                <button
                    v-if="can.delete"
                    @click="destroy"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg"
                >
                    🗑️ ลบ
                </button>
            </div>

            <template v-if="figure.variations.length > 0">
                <h2 class="text-lg font-bold mt-8 mb-3">
                    ตัวเลือกสินค้า ({{ figure.variations.length }})
                </h2>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">ตัวเลือก</th>
                            <th class="py-2">ราคา</th>
                            <th class="py-2">คลัง</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="variation in figure.variations" :key="variation.id" class="border-b">
                            <td class="py-2">{{ variation.name ?? '-' }}</td>
                            <td class="py-2">฿{{ variation.price.toLocaleString() }}</td>
                            <td class="py-2" :class="{ 'text-red-600': variation.stock === 0 }">
                                {{ variation.stock }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </template>
        </div>
    </AppLayout>
</template>