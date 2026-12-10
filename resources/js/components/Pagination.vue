<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: Array,
});
</script>

<template>
    <nav v-if="links.length > 3" class="flex flex-wrap justify-center gap-1 mt-8">
        <template v-for="(link, index) in links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                class="px-3 py-2 rounded-lg border"
                :class="link.active
                    ? 'bg-orange-500 text-white border-orange-500'
                    : 'bg-white hover:bg-gray-100 border-gray-300'"
            >
                {{ link.label }}
            </Link>

            <span v-else class="px-3 py-2 text-gray-400">
                {{ link.label }}
            </span>
        </template>
    </nav>
</template>