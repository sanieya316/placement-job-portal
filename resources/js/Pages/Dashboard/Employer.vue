<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EmptyState from '@/Components/EmptyState.vue';
import KpiCard from '@/Components/KpiCard.vue';

defineProps({
    companyName: { type: String, default: null },
    jobs: { type: Object, required: true },
    funnel: { type: Object, required: true },
});
</script>

<template>
    <Head title="Employer Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-800">Employer Dashboard</h1>
            <p v-if="companyName" class="text-sm text-gray-500">{{ companyName }}</p>
        </template>

        <div class="mx-auto max-w-6xl space-y-6 p-4 sm:p-6">
            <EmptyState v-if="!companyName" title="No company profile yet" message="A company profile is needed before you can post jobs." />

            <template v-else>
                <Link :href="route('jobs.create')" class="inline-block rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white">
                    Post Opportunity
                </Link>

                <section class="grid gap-4 sm:grid-cols-3" aria-label="Job and applicant totals">
                    <KpiCard label="Published jobs" :value="jobs.published" />
                    <KpiCard label="Pending jobs" :value="jobs.pending" hint="Saved as draft" />
                    <KpiCard label="Total applicants" :value="funnel.total" />
                </section>

                <section aria-labelledby="funnel-heading">
                    <h2 id="funnel-heading" class="mb-3 font-semibold text-gray-900">Hiring funnel</h2>
                    <div v-if="funnel.total" class="grid gap-4 sm:grid-cols-2">
                        <KpiCard label="Shortlisted" :value="funnel.shortlisted" />
                        <KpiCard label="Hired" :value="funnel.hired" />
                    </div>
                    <EmptyState v-else title="No applicants yet" message="Applicants will appear once candidates apply." />
                </section>
            </template>
        </div>
    </AuthenticatedLayout>
</template>
