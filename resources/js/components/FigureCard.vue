<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    figure: Object,
});

const emit = defineEmits(['add-to-cart']);

const isNew = computed(() => {
    const sevenDaysAgo = Date.now() - 7 * 24 * 60 * 60 * 1000;
    return new Date(props.figure.created_at).getTime() > sevenDaysAgo;
});
</script>

<template>
    <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition flex flex-col">
        <span
            v-if="isNew"
            class="self-start text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full mb-2"
        >
            🆕 สินค้าใหม่
        </span>
        
        <Link :href="`/figures/${figure.id}`" class="font-semibold mb-2 hover:underline">
            {{ figure.name }}
        </Link>

        <p class="text-orange-600 font-bold">
            ฿{{ figure.price.toLocaleString() }}
        </p>

        <p v-if="figure.stock > 0" class="text-sm text-gray-500">
            คงเหลือ {{ figure.stock }} ชิ้น
        </p>
        <p v-else class="text-sm text-red-600 font-medium">
            สินค้าหมด
        </p>

        <p v-if="figure.stock > 0 && figure.stock <= 2" class="text-sm text-orange-500">
            🔥 เหลือน้อย
        </p>

        <button
            v-if="figure.stock > 0"
            @click="emit('add-to-cart', figure)"
            class="mt-auto pt-3 text-left text-sm text-green-700 hover:text-green-900 font-medium"
        >
            🛒 ใส่ตะกร้า
        </button>
    </div>
</template>