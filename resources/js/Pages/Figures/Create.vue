<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import FigureForm from '../../components/FigureForm.vue';
</script>

<template>
    <Head title="เพิ่มสินค้า - Fuzz box" />

    <AppLayout>
        <div class="bg-white rounded-lg shadow p-6 max-w-lg">
            <h1 class="text-2xl font-bold mb-6">เพิ่มสินค้าใหม่</h1>
            <FigureForm />
        </div>
    </AppLayout>
</template>