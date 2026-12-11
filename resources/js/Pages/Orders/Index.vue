<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import Pagination from '../../components/Pagination.vue';

defineProps({
    orders: Object,
    statuses: Object,
    current: String,
});

const badge = {
    pending: 'bg-yellow-100 text-yellow-800',
    paid: 'bg-blue-100 text-blue-800',
    shipped: 'bg-purple-100 text-purple-800',
    completed: 'bg-green-100 text-green-800',
    cancelled: 'bg-gray-200 text-gray-600',
};

function formatDate(iso) {
    return new Date(iso).toLocaleString('th-TH', {
        dateStyle: 'medium',
        timeStyle: 'short',
    });
}
</script>

<template>
    <Head title="ออเดอร์ - Fuzz box" />

    <AppLayout>
        <h1 class="text-2xl font-bold mb-4">🧾 ออเดอร์ ({{ orders.total }})</h1>

        <div class="flex flex-wrap gap-2 mb-4">
            <Link
                href="/orders"
                class="px-3 py-1 rounded-full text-sm border"
                :class="current === '' ? 'bg-orange-500 text-white border-orange-500' : 'bg-white'"
            >
                ทั้งหมด
            </Link>
            <Link
                v-for="(label, key) in statuses"
                :key="key"
                :href="`/orders?status=${key}`"
                class="px-3 py-1 rounded-full text-sm border"
                :class="current === key ? 'bg-orange-500 text-white border-orange-500' : 'bg-white'"
            >
                {{ label }}
            </Link>
        </div>

        <p v-if="orders.data.length === 0" class="text-gray-500 py-10 text-center">ไม่มีออเดอร์</p>

        <div v-else class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3">เลขที่</th>
                        <th class="p-3">วันที่</th>
                        <th class="p-3">ลูกค้า</th>
                        <th class="p-3">รายการ</th>
                        <th class="p-3 text-right">ยอดรวม</th>
                        <th class="p-3">สถานะ</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="order in orders.data" :key="order.id" class="hover:bg-gray-50">
                        <td class="p-3">
                            <Link :href="`/orders/${order.id}`" class="text-orange-600 font-medium hover:underline">
                                #{{ order.id }}
                            </Link>
                        </td>
                        <td class="p-3">{{ formatDate(order.created_at) }}</td>
                        <td class="p-3">{{ order.customer_name }}</td>
                        <td class="p-3">{{ order.items_count }} รายการ</td>
                        <td class="p-3 text-right">฿{{ order.total.toLocaleString() }}</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded-full text-xs" :class="badge[order.status]">
                                {{ statuses[order.status] }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="orders.links" />
    </AppLayout>
</template>