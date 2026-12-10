<script setup>
import { ref } from 'vue';

const name = ref('');
const count = ref(0);
</script>

<template>
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-bold mb-3">🧪 ทดลอง Vue</h2>

        <input
            v-model="name"
            placeholder="พิมพ์ชื่อของคุณ"
            class="border border-gray-300 rounded-lg px-3 py-2 mb-3 w-full"
        >

        <p class="mb-3">สวัสดี {{ name || 'ผู้มาเยือน' }} 👋</p>

        <button
            @click="count++"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg"
        >
            กดแล้ว {{ count }} ครั้ง
        </button>
        
        <button
            @click="count=0"
            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg"
        >
            รีเซ็ต
        </button>
    </div>
</template>