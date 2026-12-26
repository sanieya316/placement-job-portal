<script setup>
defineProps({
    title: { type: String, required: true },
    message: { type: String, required: true },
});
</script>

<template>
    <div class="rounded-lg border border-dashed border-gray-300 p-6 text-center">
        <p class="font-medium text-gray-900">{{ title }}</p>
        <p class="mt-1 text-sm text-gray-500">{{ message }}</p>
        <div class="mt-3"><slot /></div>
    </div>
</template>
