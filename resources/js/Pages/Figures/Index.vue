<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import FigureSearch from '../../components/FigureSearch.vue';
import Pagination from '../../components/Pagination.vue';

defineProps({
    figures: Object,
    filters: Object,
});
</script>

<template>
    <Head title="สินค้าทั้งหมด - Fuzz box" />

    <AppLayout>
        <FigureSearch
            :figures="figures.data"
            :total="figures.total"
            :filters="filters"
        />
        <Pagination :links="figures.links" />
    </AppLayout>
</template>