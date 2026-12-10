<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import FigureCard from './FigureCard.vue';
import { useCartStore } from '../stores/cart';

const props = defineProps({
    figures: Array,
    total: Number,
    filters: Object,
});

const cart = useCartStore();

const keyword = ref(props.filters.search);
const inStockOnly = ref(props.filters.in_stock);
const sortBy = ref(props.filters.sort);

function search() {
    router.get(
        '/figures',
        {
            search: keyword.value || undefined,
            in_stock: inStockOnly.value ? 1 : undefined,
            sort: sortBy.value !== 'default' ? sortBy.value : undefined,
        },
        {
            preserveState: true,
            replace: true,
        }
    );
}

// พิมพ์ค้นหา: รอให้หยุดพิมพ์ 0.3 วินาทีก่อนค่อยถาม
let timer = null;
watch(keyword, () => {
    clearTimeout(timer);
    timer = setTimeout(search, 300);
});

// ติ๊ก checkbox หรือเปลี่ยนการเรียง: ถามทันที
watch([inStockOnly, sortBy], search);
</script>

<template>
    <div>
        <input
            v-model="keyword"
            placeholder="🔍 ค้นหาสินค้า เช่น สตาร์วอร์, Pepsi, กันดั้ม"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 mb-4 focus:outline-none focus:ring-2 focus:ring-orange-400"
        >

        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" v-model="inStockOnly" class="w-4 h-4">
                แสดงเฉพาะสินค้าที่มีของ
            </label>

            <select v-model="sortBy" class="border border-gray-300 rounded-lg px-3 py-2">
                <option value="default">เรียง: ค่าเริ่มต้น</option>
                <option value="price-asc">ราคา ต่ำ → สูง</option>
                <option value="price-desc">ราคา สูง → ต่ำ</option>
                <option value="name">ชื่อ ก → ฮ</option>
            </select>
        </div>

        <h1 class="text-2xl font-bold mb-4">
            สินค้า ({{ total }} รายการ)
        </h1>

        <p v-if="figures.length === 0" class="text-gray-500 text-center py-10">
            😢 ไม่พบสินค้าที่ตรงกับเงื่อนไข
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            <FigureCard
                v-for="figure in figures"
                :key="figure.id"
                :figure="figure"
                @add-to-cart="cart.add"
            />
        </div>
    </div>
</template>