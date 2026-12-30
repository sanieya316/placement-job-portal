<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: { type: String, required: true },
});

const colors = {
    submitted: 'bg-blue-100 text-blue-800',
    screening: 'bg-amber-100 text-amber-800',
    interview: 'bg-purple-100 text-purple-800',
    offered: 'bg-teal-100 text-teal-800',
    hired: 'bg-green-100 text-green-800',
    rejected: 'bg-red-100 text-red-800',
};
const color = computed(() => colors[props.status] ?? 'bg-gray-100 text-gray-800');
</script>

<template>
    <span :class="color" class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium capitalize">
        {{ status }}
    </span>
</template>
