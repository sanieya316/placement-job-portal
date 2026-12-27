<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EmptyState from '@/Components/EmptyState.vue';
import JobCard from '@/Components/JobCard.vue';
import Pagination from '@/Components/Pagination.vue';
import { useJobFilters } from '@/Composables/useJobFilters';

const props = defineProps({
    jobs: { type: Object, required: true },
    filters: { type: Object, required: true },
    workModes: { type: Array, required: true },
    types: { type: Array, required: true },
});

const { filters: form, reset } = useJobFilters(props.filters);
const field = 'w-full rounded-md border-gray-300 text-sm shadow-sm';
</script>

<template>
    <Head title="Opportunities" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-800">Active opportunities</h1>
        </template>

        <div class="mx-auto max-w-6xl space-y-4 p-4 sm:p-6">
            <form role="search" class="grid gap-3 rounded-lg bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4" @submit.prevent>
                <input v-model="form.q" type="search" maxlength="100" aria-label="Search title or company" placeholder="Search title or company" :class="field" />
                <select v-model="form.work_mode" aria-label="Work mode" :class="field">
                    <option value="">Any work mode</option>
                    <option v-for="mode in workModes" :key="mode" :value="mode">{{ mode }}</option>
                </select>
                <input v-model="form.city" maxlength="100" aria-label="City" placeholder="City" :class="field" />
                <select v-model="form.type" aria-label="Job type" :class="field">
                    <option value="">Any type</option>
                    <option v-for="type in types" :key="type" :value="type">{{ type }}</option>
                </select>
                <button type="button" class="justify-self-start text-sm underline" @click="reset">Clear filters</button>
            </form>

            <p class="text-sm text-gray-600" aria-live="polite">{{ jobs.meta.total }} found</p>

            <EmptyState v-if="!jobs.data.length" title="No matching opportunities" message="Try changing or clearing the filters." />
            <ul v-else class="grid gap-4 md:grid-cols-2">
                <li v-for="job in jobs.data" :key="job.id"><JobCard :job="job" /></li>
            </ul>

            <Pagination :links="jobs.links" :meta="jobs.meta" />
        </div>
    </AuthenticatedLayout>
</template>
