import { defineStore } from 'pinia';
import { ref, computed, watch } from 'vue';

const STORAGE_KEY = 'fuzzbox-cart';

function loadCart() {
    try {
        return JSON.parse(localStorage.getItem(STORAGE_KEY)) ?? [];
    } catch {
        return [];
    }
}

export const useCartStore = defineStore('cart', () => {
    const items = ref(loadCart());

    watch(
        items,
        (value) => {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(value));
        },
        { deep: true }
    );

    const count = computed(() => items.value.length);

    const total = computed(() =>
        items.value.reduce((sum, item) => sum + item.price, 0)
    );

    function add(figure) {
        items.value.push({
            id: figure.id,
            name: figure.name,
            price: figure.price,
        });
    }

    function clear() {
        items.value = [];
    }

    return { items, count, total, add, clear };
});