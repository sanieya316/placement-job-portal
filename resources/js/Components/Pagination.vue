<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: { type: Object, required: true },
    meta: { type: Object, required: true },
});
</script>

<template>
    <nav v-if="meta.last_page > 1" class="flex items-center justify-between gap-3 text-sm" aria-label="Pagination">
        <Link v-if="links.prev" :href="links.prev" class="rounded-md border bg-white px-3 py-2">Previous</Link>
        <span v-else />
        <span class="text-gray-600">Page {{ meta.current_page }} of {{ meta.last_page }}</span>
        <Link v-if="links.next" :href="links.next" class="rounded-md border bg-white px-3 py-2">Next</Link>
        <span v-else />
    </nav>
</template>
