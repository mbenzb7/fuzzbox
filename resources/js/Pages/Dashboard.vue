<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';

const props = defineProps({
    stats: Object,
    daily: Array,
    top: Array,
    low_stock: Array,
    recent: Array,
    statuses: Object,
});

const baht = (n) => '฿' + Number(n).toLocaleString();

const maxSales = computed(() => Math.max(...props.daily.map((d) => d.sales), 1));

const weekTotal = computed(() => props.daily.reduce((sum, d) => sum + d.sales, 0));
</script>

<template>
    <Head title="Dashboard - Fuzz box" />

    <AppLayout>
        <h1 class="text-2xl font-bold mb-6">📊 ภาพรวมร้าน</h1>

        <!-- การ์ดสรุป -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-500">ยอดขายวันนี้</p>
                <p class="text-2xl font-bold text-orange-600">{{ baht(stats.today_sales) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-500">ออเดอร์วันนี้</p>
                <p class="text-2xl font-bold">{{ stats.today_orders }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-sm text-gray-500">ยอดขายเดือนนี้</p>
                <p class="text-2xl font-bold text-orange-600">{{ baht(stats.month_sales) }}</p>
            </div>
            <Link href="/orders?status=pending" class="bg-white rounded-lg shadow p-4 hover:shadow-lg">
                <p class="text-sm text-gray-500">รอชำระเงิน</p>
                <p class="text-2xl font-bold" :class="stats.pending > 0 ? 'text-yellow-600' : ''">
                    {{ stats.pending }}
                </p>
            </Link>
        </div>

        <!-- กราฟ 7 วัน -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <div class="flex justify-between items-baseline mb-4">
                <h2 class="text-lg font-bold">ยอดขาย 7 วันล่าสุด</h2>
                <p class="text-sm text-gray-500">รวม {{ baht(weekTotal) }}</p>
            </div>

            <div class="flex items-end gap-2 h-48">
                <div
                    v-for="day in daily"
                    :key="day.label"
                    class="flex-1 flex flex-col items-center justify-end h-full"
                    :title="`${day.label}: ${baht(day.sales)} (${day.orders} ออเดอร์)`"
                >
                    <span class="text-xs text-gray-600 mb-1">
                        {{ day.sales > 0 ? Number(day.sales).toLocaleString() : '' }}
                    </span>
                    <div
                        class="w-full bg-orange-400 hover:bg-orange-500 rounded-t"
                        :style="{ height: (day.sales / maxSales * 100) + '%' }"
                    ></div>
                </div>
            </div>

            <div class="flex gap-2 mt-2">
                <span v-for="day in daily" :key="day.label" class="flex-1 text-center text-xs text-gray-500">
                    {{ day.label }}
                </span>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- สินค้าขายดี -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold mb-4">🏆 สินค้าขายดี</h2>
                <p v-if="top.length === 0" class="text-gray-500 text-sm">ยังไม่มีข้อมูล</p>
                <ol v-else class="space-y-3">
                    <li v-for="(item, index) in top" :key="item.name" class="flex gap-3">
                        <span class="font-bold text-orange-600 w-5">{{ index + 1 }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="truncate">{{ item.name }}</p>
                            <p class="text-xs text-gray-500">{{ item.qty }} ชิ้น · {{ baht(item.revenue) }}</p>
                        </div>
                    </li>
                </ol>
            </div>

            <!-- ใกล้หมด -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold mb-4">⚠️ สินค้าใกล้หมด (≤ 2 ชิ้น)</h2>
                <p v-if="low_stock.length === 0" class="text-gray-500 text-sm">สต็อกเพียงพอทุกชิ้น 👍</p>
                <ul v-else class="divide-y">
                    <li v-for="figure in low_stock" :key="figure.id" class="py-2 flex justify-between gap-3">
                        <Link :href="`/figures/${figure.id}`" class="truncate hover:underline">{{ figure.name }}</Link>
                        <span
                            class="text-sm font-medium whitespace-nowrap"
                            :class="figure.stock === 0 ? 'text-red-600' : 'text-yellow-600'"
                        >
                            {{ figure.stock === 0 ? 'หมด' : `เหลือ ${figure.stock}` }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <div class="flex justify-between items-baseline mb-4">
                <h2 class="text-lg font-bold">🧾 ออเดอร์ล่าสุด</h2>
                <Link href="/orders" class="text-sm text-orange-600 hover:underline">ดูทั้งหมด →</Link>
            </div>

            <ul class="divide-y">
                <li v-for="order in recent" :key="order.id" class="py-3 flex justify-between gap-4">
                    <div class="min-w-0">
                        <Link :href="`/orders/${order.id}`" class="font-medium hover:underline">
                            #{{ order.id }} · {{ order.customer }}
                        </Link>
                        <p class="text-xs text-gray-500 truncate">{{ order.items }}</p>
                    </div>
                    <div class="text-right whitespace-nowrap">
                        <p class="font-medium">{{ baht(order.total) }}</p>
                        <p class="text-xs text-gray-500">{{ statuses[order.status] }}</p>
                    </div>
                </li>
            </ul>
        </div>
    </AppLayout>
</template>