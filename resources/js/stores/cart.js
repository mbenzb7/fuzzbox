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

    const count = computed(() =>
        items.value.reduce((sum, item) => sum + item.quantity, 0)
    );

    const total = computed(() =>
        items.value.reduce((sum, item) => sum + item.price * item.quantity, 0)
    );

    function add(figure) {
        const existing = items.value.find((item) => item.id === figure.id);

        if (existing) {
            existing.quantity++;
        } else {
            items.value.push({
                id: figure.id,
                name: figure.name,
                price: figure.price,
                quantity: 1,
            });
        }
    }

    function decrease(id) {
        const existing = items.value.find((item) => item.id === id);
        if (!existing) return;

        existing.quantity--;
        if (existing.quantity <= 0) {
            remove(id);
        }
    }

    function remove(id) {
        items.value = items.value.filter((item) => item.id !== id);
    }

    function clear() {
        items.value = [];
    }

    return { items, count, total, add, decrease, remove, clear };
});