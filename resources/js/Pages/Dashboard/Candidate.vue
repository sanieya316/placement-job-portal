<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EmptyState from '@/Components/EmptyState.vue';
import KpiCard from '@/Components/KpiCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    completeness: { type: Number, required: true },
    missing: { type: Array, required: true },
    statusCounts: { type: [Object, Array], required: true },
    timeline: { type: Array, required: true },
    activeJobs: { type: Number, required: true },
});

const counts = computed(() => Object.entries(props.statusCounts));
</script>

<template>
    <Head title="Candidate Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-800">Candidate Dashboard</h1>
        </template>

        <div class="mx-auto max-w-6xl space-y-6 p-4 sm:p-6">
            <section class="rounded-lg bg-white p-5 shadow-sm" aria-labelledby="profile-heading">
                <div class="flex justify-between gap-4">
                    <h2 id="profile-heading" class="font-semibold text-gray-900">Profile completeness</h2>
                    <span class="font-semibold text-gray-900">{{ completeness }}%</span>
                </div>
                <div
                    class="mt-3 h-3 rounded-full bg-gray-200"
                    role="progressbar"
                    aria-label="Profile completeness"
                    :aria-valuenow="completeness"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div class="h-3 rounded-full bg-indigo-600" :style="{ width: `${completeness}%` }" />
                </div>
                <p v-if="missing.length" class="mt-2 text-sm text-gray-500">Still to add: {{ missing.join(', ') }}</p>
            </section>

            <section aria-labelledby="status-heading">
                <h2 id="status-heading" class="mb-3 font-semibold text-gray-900">Applications by status</h2>
                <div v-if="counts.length" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <KpiCard v-for="[status, total] in counts" :key="status" :label="status[0].toUpperCase() + status.slice(1)" :value="total" />
                </div>
                <EmptyState v-else title="No applications yet" message="Your applications will be counted here." />
            </section>

            <section class="rounded-lg bg-white p-5 shadow-sm" aria-labelledby="timeline-heading">
                <h2 id="timeline-heading" class="font-semibold text-gray-900">Recent application activity</h2>
                <ol v-if="timeline.length" class="mt-4 space-y-4 border-l-2 border-gray-200 pl-4">
                    <li v-for="item in timeline" :key="item.id">
                        <div class="flex flex-wrap items-center gap-2">
                            <StatusBadge :status="item.status" />
                            <span class="text-sm text-gray-500">{{ item.date }}</span>
                        </div>
                        <p class="mt-1 break-words text-gray-900">{{ item.job }} · {{ item.company }}</p>
                    </li>
                </ol>
                <EmptyState v-else class="mt-4" title="Nothing to show" message="Status changes will appear here." />
            </section>

            <Link :href="route('jobs.index')" class="inline-block rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white">
                Browse {{ activeJobs }} active opportunities
            </Link>
        </div>
    </AuthenticatedLayout>
</template>
