<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    figure: {
        type: Object,
        default: null,
    },
});

const form = useForm({
    name: props.figure?.name ?? '',
    price: props.figure?.price ?? '',
    stock: props.figure?.stock ?? 0,
});

function submit() {
    if (props.figure) {
        form.put(`/figures/${props.figure.id}`);
    } else {
        form.post('/figures');
    }
}
</script>

<template>
    <form @submit.prevent="submit">
        <div class="mb-4">
            <label class="block font-medium mb-1">ชื่อสินค้า</label>
            <input v-model="form.name" type="text"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
            <p v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</p>
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1">ราคา (บาท)</label>
            <input v-model="form.price" type="number"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
            <p v-if="form.errors.price" class="text-red-600 text-sm mt-1">{{ form.errors.price }}</p>
        </div>

        <div class="mb-6">
            <label class="block font-medium mb-1">สต็อก (ชิ้น)</label>
            <input v-model="form.stock" type="number"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
            <p v-if="form.errors.stock" class="text-red-600 text-sm mt-1">{{ form.errors.stock }}</p>
        </div>

        <div class="flex gap-2">
            <button type="submit" :disabled="form.processing"
                    class="bg-orange-500 hover:bg-orange-600 disabled:opacity-50 text-white px-4 py-2 rounded-lg">
                {{ form.processing ? 'กำลังบันทึก...' : (figure ? 'บันทึกการแก้ไข' : 'บันทึก') }}
            </button>

            <Link :href="figure ? `/figures/${figure.id}` : '/figures'"
                  class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                ยกเลิก
            </Link>
        </div>
    </form>
</template>