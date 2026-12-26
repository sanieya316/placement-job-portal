<script setup>
defineProps({
    label: { type: String, required: true },
    value: { type: [Number, String], required: true },
    hint: { type: String, default: '' },
});
</script>

<template>
    <div class="rounded-lg bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-gray-500">{{ label }}</p>
        <p class="mt-2 text-3xl font-semibold text-gray-900">{{ value }}</p>
        <p v-if="hint" class="mt-1 text-sm text-gray-500">{{ hint }}</p>
    </div>
</template>
