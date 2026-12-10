<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import FigureForm from '../../components/FigureForm.vue';

defineProps({
    figure: Object,
});
</script>

<template>
    <Head :title="`แก้ไข ${figure.name} - Fuzz box`" />

    <AppLayout>
        <div class="bg-white rounded-lg shadow p-6 max-w-lg">
            <h1 class="text-2xl font-bold mb-6">แก้ไขสินค้า</h1>
            <FigureForm :figure="figure" />
        </div>
    </AppLayout>
</template>