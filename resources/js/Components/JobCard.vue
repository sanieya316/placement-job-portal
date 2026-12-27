<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    job: { type: Object, required: true },
});
</script>

<template>
    <article class="flex h-full flex-col break-words rounded-lg bg-white p-5 shadow-sm">
        <h2 class="font-semibold text-gray-900">{{ job.title }}</h2>
        <p class="text-sm text-gray-500">{{ job.company?.name }} · {{ job.city || 'City not given' }}</p>
        <p class="mt-2 text-xs capitalize text-gray-600">{{ job.work_mode }} · {{ job.type }}</p>
        <ul v-if="job.skills?.length" class="mt-3 flex flex-wrap gap-2" aria-label="Required skills">
            <li v-for="skill in job.skills" :key="skill" class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs">{{ skill }}</li>
        </ul>
        <Link :href="route('jobs.show', job.id)" class="mt-4 text-sm font-semibold text-indigo-700 underline">
            View details<span class="sr-only"> for {{ job.title }}</span>
        </Link>
    </article>
</template>
