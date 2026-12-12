<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const open = ref(false);

function timeAgo(iso) {
    const minutes = Math.floor((Date.now() - new Date(iso)) / 60000);
    if (minutes < 1) return 'เมื่อสักครู่';
    if (minutes < 60) return `${minutes} นาทีที่แล้ว`;
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours} ชั่วโมงที่แล้ว`;
    return `${Math.floor(hours / 24)} วันที่แล้ว`;
}
</script>

<template>
    <div class="relative">
        <button @click="open = !open" class="relative p-1 text-xl" title="แจ้งเตือน">
            🔔
            <span
                v-if="page.props.notifications.unread > 0"
                class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full min-w-5 h-5 px-1 flex items-center justify-center"
            >
                {{ page.props.notifications.unread }}
            </span>
        </button>

        <div
            v-if="open"
            class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border z-10"
        >
            <div class="flex justify-between items-center px-4 py-2 border-b">
                <span class="font-bold text-sm">แจ้งเตือน</span>
                <Link
                    v-if="page.props.notifications.unread > 0"
                    href="/notifications/read-all"
                    method="post"
                    as="button"
                    preserve-scroll
                    class="text-xs text-orange-600 hover:underline"
                >
                    อ่านทั้งหมด
                </Link>
            </div>

            <p v-if="page.props.notifications.latest.length === 0" class="px-4 py-6 text-sm text-gray-500 text-center">
                ยังไม่มีแจ้งเตือน
            </p>

            <Link
                v-for="n in page.props.notifications.latest"
                :key="n.id"
                :href="`/notifications/${n.id}`"
                method="post"
                as="button"
                @click="open = false"
                class="block w-full text-left px-4 py-3 border-b last:border-b-0 hover:bg-gray-50"
                :class="n.read ? 'text-gray-500' : 'bg-orange-50'"
            >
                <p class="text-sm" :class="n.read ? '' : 'font-medium text-gray-800'">{{ n.message }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ timeAgo(n.created_at) }}</p>
            </Link>
        </div>
    </div>
</template>