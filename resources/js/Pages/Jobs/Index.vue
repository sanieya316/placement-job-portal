<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EmptyState from '@/Components/EmptyState.vue';

defineProps({
    jobs: { type: Object, required: true },
});
</script>

<template>
    <Head title="Opportunities" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-800">Active opportunities</h1>
        </template>

        <div class="mx-auto max-w-6xl space-y-4 p-4 sm:p-6">
            <EmptyState v-if="!jobs.data.length" title="No active opportunities" message="Please check again later." />

            <ul v-else class="grid gap-4 md:grid-cols-2">
                <li v-for="job in jobs.data" :key="job.id" class="break-words rounded-lg bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-gray-900">{{ job.title }}</h2>
                    <p class="text-sm text-gray-500">{{ job.company?.name }} · {{ job.location || 'Location not given' }}</p>
                    <p class="mt-2 text-gray-700">{{ job.description }}</p>
                </li>
            </ul>

            <nav class="flex justify-between text-sm" aria-label="Pagination">
                <Link v-if="jobs.links.prev" :href="jobs.links.prev" class="underline">Previous</Link>
                <Link v-if="jobs.links.next" :href="jobs.links.next" class="ml-auto underline">Next</Link>
            </nav>
        </div>
    </AuthenticatedLayout>
</template>
