<script setup>
import { Link } from '@inertiajs/vue3';
import { useCartStore } from '../stores/cart';

const cart = useCartStore();
</script>

<template>
    <nav class="bg-white shadow">
        <div class="max-w-4xl mx-auto px-4 py-3 flex justify-between items-center">
            <Link href="/figures" class="text-xl font-bold">🧸 Fuzz box</Link>

            <div class="flex items-center gap-3">
                <span
                    v-if="cart.count > 0"
                    class="flex items-center gap-2 text-sm bg-green-100 text-green-800 px-3 py-1 rounded-full"
                >
                    🛒 {{ cart.count }} ชิ้น · ฿{{ cart.total.toLocaleString() }}
                    <button @click="cart.clear()" class="hover:text-red-600" title="ล้างตะกร้า">✕</button>
                </span>
                <template v-if="$page.props.auth.user">
                    <span class="text-sm text-gray-600">
                        สวัสดี {{ $page.props.auth.user.name }}
                        ({{ $page.props.auth.user.role === 'owner' ? 'เจ้าของ' : 'พนักงาน' }})
                    </span>

                    <Link href="/figures/create"
                          class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg">
                        + เพิ่มสินค้า
                    </Link>

                    <Link href="/logout" method="post" as="button"
                          class="text-sm text-gray-500 hover:underline">
                        ออกจากระบบ
                    </Link>
                </template>

                <Link v-else href="/login" class="text-sm text-gray-600 hover:underline">
                    เข้าสู่ระบบ
                </Link>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-6">
        <slot />
    </main>

    <footer class="text-center text-sm text-gray-500 py-6">
        © 2026 Fuzz box · ร้านโมเดลฟิกเกอร์มือสองของเบนซ์
    </footer>
</template>