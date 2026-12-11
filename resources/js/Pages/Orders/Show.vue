<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';

const props = defineProps({
    order: Object,
    statuses: Object,
    can: Object,
});

const form = useForm({
    status: props.order.status,
});

function save() {
    if (form.status === 'cancelled' && !confirm('ยกเลิกออเดอร์นี้และคืนสต็อกจริงไหม?')) {
        return;
    }

    form.patch(`/orders/${props.order.id}/status`);
}

function canChoose(key) {
    if (key === 'cancelled') return props.can.cancel;
    return true;
}
</script>

<template>
    <Head :title="`ออเดอร์ #${order.id} - Fuzz box`" />

    <AppLayout>
        <Link href="/orders" class="text-sm text-gray-500 hover:underline">← กลับไปรายการออเดอร์</Link>

        <div class="bg-white rounded-lg shadow p-6 mt-4">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-2xl font-bold">ออเดอร์ #{{ order.id }}</h1>
                    <p class="text-gray-600">{{ order.customer_name }} · {{ order.customer_phone }}</p>
                    <p class="text-sm text-gray-500">
                        {{ new Date(order.created_at).toLocaleString('th-TH', { dateStyle: 'medium', timeStyle: 'short' }) }}
                    </p>
                </div>
                <span class="text-lg font-bold">{{ statuses[order.status] }}</span>
            </div>

            <table class="w-full text-left text-sm mb-6">
                <thead class="border-b">
                    <tr>
                        <th class="py-2">สินค้า</th>
                        <th class="py-2 text-right">ราคา</th>
                        <th class="py-2 text-right">จำนวน</th>
                        <th class="py-2 text-right">รวม</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="item in order.items" :key="item.id">
                        <td class="py-2">
                            {{ item.name }}
                            <span v-if="!item.figure_id" class="text-xs text-gray-400">(สินค้าถูกลบแล้ว)</span>
                        </td>
                        <td class="py-2 text-right">฿{{ item.price.toLocaleString() }}</td>
                        <td class="py-2 text-right">{{ item.quantity }}</td>
                        <td class="py-2 text-right">฿{{ (item.price * item.quantity).toLocaleString() }}</td>
                    </tr>
                </tbody>
                <tfoot class="border-t font-bold">
                    <tr>
                        <td colspan="3" class="py-2 text-right">ยอดรวม</td>
                        <td class="py-2 text-right text-orange-600">฿{{ order.total.toLocaleString() }}</td>
                    </tr>
                </tfoot>
            </table>

            <form v-if="can.update" @submit.prevent="save" class="flex items-center gap-3">
                <label class="font-medium">เปลี่ยนสถานะ:</label>
                <select v-model="form.status" class="border border-gray-300 rounded-lg px-3 py-2">
                    <option
                        v-for="(label, key) in statuses"
                        :key="key"
                        :value="key"
                        :disabled="!canChoose(key)"
                    >
                        {{ label }}
                    </option>
                </select>
                <button
                    type="submit"
                    :disabled="form.processing || form.status === order.status"
                    class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white px-4 py-2 rounded-lg"
                >
                    บันทึก
                </button>
            </form>
            <p v-else class="text-sm text-gray-500">ออเดอร์นี้ปิดแล้ว เปลี่ยนสถานะไม่ได้</p>
        </div>
    </AppLayout>
</template>